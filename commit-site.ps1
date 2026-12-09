param([string]$msg = "")
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8
$OutputEncoding = [System.Text.Encoding]::UTF8
Set-Location $PSScriptRoot

git add .
$diff = git status --porcelain
if (-not $diff) {
    Write-Host "Нечего коммитить - сайт не менялся" -ForegroundColor Yellow
    exit 0
}

if ($msg -eq "") { $msg = "авто-коммит темы" }
$commitMsg = "тема: " + $msg

git commit -m $commitMsg
git push
Write-Host ("OK: " + $commitMsg) -ForegroundColor Green