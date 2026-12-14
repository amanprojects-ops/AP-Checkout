@echo off
setlocal enabledelayedexpansion

REM ============================================================================
REM AP Checkout - Version Update, Git Tag & Release Script (Windows)
REM Usage:
REM   update-version.bat [patch|minor|major|X.Y.Z] [--push]
REM ============================================================================

cd /d "%~dp0"

where git >nul 2>nul
if errorlevel 1 (
    echo [ERROR] git is not installed or not in PATH.
    exit /b 1
)

if not exist "VERSION" (
    echo 1.0.0> VERSION
)

set /p CURRENT_VER=<VERSION
set "CURRENT_VER=%CURRENT_VER: =%"
if "%CURRENT_VER%"=="" set "CURRENT_VER=1.0.0"

for /f "tokens=1,2,3 delims=." %%a in ("%CURRENT_VER%") do (
    set "MAJOR=%%a"
    set "MINOR=%%b"
    set "PATCH=%%c"
)

set "BUMP_ARG=%~1"
set "PUSH_ARG=%~2"
if /i "%BUMP_ARG%"=="--push" (
    set "PUSH_ARG=--push"
    set "BUMP_ARG="
)

echo ========================================================
echo  AP Checkout - Release ^& Version Manager
echo  Current Version: v%CURRENT_VER%
echo ========================================================
echo.

if "%BUMP_ARG%"=="" (
    echo Select version bump:
    echo   [1] Patch ^(bug fixes^)     -^> %MAJOR%.%MINOR%.!PATCH! + 1
    echo   [2] Minor ^(new features^)  -^> %MAJOR%.!MINOR! + 1.0
    echo   [3] Major ^(breaking^)      -^> !MAJOR! + 1.0.0
    echo   [4] Custom ^(enter X.Y.Z^)
    echo.
    set /p "CHOICE=Enter choice [1-4]: "
    if "!CHOICE!"=="1" set "BUMP_ARG=patch"
    if "!CHOICE!"=="2" set "BUMP_ARG=minor"
    if "!CHOICE!"=="3" set "BUMP_ARG=major"
    if "!CHOICE!"=="4" (
        set /p "BUMP_ARG=Enter custom version (e.g. 1.2.0): "
    )
)

if /i "%BUMP_ARG%"=="patch" (
    set /a PATCH+=1
    set "NEW_VER=!MAJOR!.!MINOR!.!PATCH!"
) else if /i "%BUMP_ARG%"=="minor" (
    set /a MINOR+=1
    set "PATCH=0"
    set "NEW_VER=!MAJOR!.!MINOR!.0"
) else if /i "%BUMP_ARG%"=="major" (
    set /a MAJOR+=1
    set "MINOR=0"
    set "PATCH=0"
    set "NEW_VER=!MAJOR!.0.0"
) else (
    set "NEW_VER=%BUMP_ARG%"
)

REM Strip leading v if user typed v1.2.3
if /i "!NEW_VER:~0,1!"=="v" set "NEW_VER=!NEW_VER:~1!"

echo !NEW_VER!| findstr /r "^[0-9][0-9]*\.[0-9][0-9]*\.[0-9][0-9]*$" >nul
if errorlevel 1 (
    echo [ERROR] Invalid semantic version: "!NEW_VER!". Expected X.Y.Z
    exit /b 1
)

git rev-parse -q --verify "refs/tags/v!NEW_VER!" >nul 2>nul
if not errorlevel 1 (
    echo [ERROR] Git tag v!NEW_VER! already exists!
    exit /b 1
)

REM Warn if there are other uncommitted changes
for /f "delims=" %%s in ('git status --porcelain') do (
    echo [ERROR] Working tree has uncommitted changes. Please commit or stash them first.
    git status --short
    exit /b 1
)

for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyy-MM-dd"') do set "TODAY=%%i"
if "%TODAY%"=="" set "TODAY=%DATE%"

set "PREV_TAG="
for /f "delims=" %%t in ('git describe --tags "--abbrev=0" 2^>nul') do set "PREV_TAG=%%t"

if not exist "releases" mkdir "releases"
set "REL_NOTES=releases\RELEASE-v!NEW_VER!.md"
set "REL_ZIP=releases\ap-checkout-v!NEW_VER!.zip"

(
    echo ## [v!NEW_VER!] - !TODAY!
    echo.
    echo ### Changes
) > "%REL_NOTES%"

if not "%PREV_TAG%"=="" (
    set "COMMIT_CNT=0"
    for /f "delims=" %%c in ('git rev-list --count "%PREV_TAG%..HEAD" 2^>nul') do set "COMMIT_CNT=%%c"
    if "!COMMIT_CNT!"=="0" (
        echo - Version bump and release maintenance>> "%REL_NOTES%"
    ) else (
        git log "%PREV_TAG%..HEAD" --pretty=format:"- %%s (%%h)" >> "%REL_NOTES%"
    )
) else (
    git log -n 20 --pretty=format:"- %%s (%%h)" >> "%REL_NOTES%"
)
echo.>> "%REL_NOTES%"

REM Prepend new release section into CHANGELOG.md
if exist "CHANGELOG.md" (
    powershell -NoProfile -Command "$notes = [System.IO.File]::ReadAllText((Join-Path $PWD '%REL_NOTES%')); $cl = [System.IO.File]::ReadAllText((Join-Path $PWD 'CHANGELOG.md')); if ($cl -match '(?s)^(# Changelog.*?\r?\n\r?\n)(.*)$') { $out = $matches[1] + $notes + [Environment]::NewLine + $matches[2] } else { $out = '# Changelog' + [Environment]::NewLine + [Environment]::NewLine + $notes + [Environment]::NewLine + $cl }; [System.IO.File]::WriteAllText((Join-Path $PWD 'CHANGELOG.md'), $out, [System.Text.UTF8Encoding]::new($false))"
    if errorlevel 1 (
        echo [ERROR] Failed to update CHANGELOG.md.
        exit /b 1
    )
) else (
    (
        echo # Changelog
        echo.
        type "%REL_NOTES%"
    ) > CHANGELOG.md
)

powershell -NoProfile -Command "[System.IO.File]::WriteAllText((Join-Path $PWD 'VERSION'), '!NEW_VER!' + \"`n\", [System.Text.UTF8Encoding]::new($false))"

git add VERSION CHANGELOG.md
git commit -m "chore(release): bump version to v!NEW_VER!"
if errorlevel 1 (
    echo [ERROR] Git commit failed.
    exit /b 1
)

git tag -a "v!NEW_VER!" -F "%REL_NOTES%"
if errorlevel 1 (
    echo [ERROR] Git tag creation failed.
    exit /b 1
)

git archive --format=zip --output="%REL_ZIP%" "v!NEW_VER!"

echo.
echo [OK] Created commit and annotated tag v!NEW_VER!
echo [OK] Updated VERSION and CHANGELOG.md
echo [OK] Release notes: %REL_NOTES%
echo [OK] Release archive: %REL_ZIP%

if /i "%PUSH_ARG%"=="--push" (
    set "DO_PUSH=y"
) else (
    set /p "DO_PUSH=Push branch and tag v!NEW_VER! to origin? [y/N]: "
)

if /i "!DO_PUSH!"=="y" (
    git push origin main --follow-tags
    where gh >nul 2>nul
    if not errorlevel 1 (
        gh release create "v!NEW_VER!" "%REL_ZIP%" --title "AP Checkout v!NEW_VER!" --notes-file "%REL_NOTES%"
    ) else (
        echo [INFO] GitHub CLI ^(gh^) not found. Tag pushed; create GitHub Release from v!NEW_VER! on GitHub or install gh.
    )
)

endlocal
