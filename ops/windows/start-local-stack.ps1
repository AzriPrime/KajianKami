$ErrorActionPreference = 'Stop'
$repo = 'D:\Azri\TUGAS\LSV\KajianKami'
if (-not (Test-Path -LiteralPath $repo -PathType Container)) { throw 'KajianKami repository is unavailable.' }

docker desktop start | Out-Null
$ready = $false
for ($attempt = 0; $attempt -lt 30; $attempt++) {
    docker info --format '{{.ServerVersion}}' *> $null
    if ($LASTEXITCODE -eq 0) { $ready = $true; break }
    Start-Sleep -Seconds 2
}
if (-not $ready) { throw 'Docker Desktop daemon did not become ready.' }

wsl -d Ubuntu-24.04 -- true | Out-Null
if ($LASTEXITCODE -ne 0) { throw 'WSL Ubuntu did not start.' }

Push-Location -LiteralPath $repo
try {
    docker compose -p kajiankami up --detach --wait
    if ($LASTEXITCODE -ne 0) { throw 'KajianKami Compose startup failed.' }
} finally { Pop-Location }
