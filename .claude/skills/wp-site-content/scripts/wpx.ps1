# WP-CLI в окружении сайта Local. Окружение берётся из app\.envrc, который Local пишет при старте сайта.
# Пример: .\wpx.ps1 -Site gamedevua post list '--fields=ID,post_name'
param(
	[Parameter(Mandatory = $true)][string]$Site,
	[Parameter(ValueFromRemainingArguments = $true)][string[]]$WpArgs
)

$root = if ($env:LOCALWP_SITES) { $env:LOCALWP_SITES } else { 'E:\LocalWP_SitesTemp' }
$siteDir = Join-Path $root $Site
$envrc = Join-Path $siteDir 'app\.envrc'
if (-not (Test-Path $envrc)) {
	Write-Error "Нет $envrc. Сайт не создан в Local или ни разу не запускался."
	exit 1
}

foreach ($line in Get-Content $envrc) {
	if ($line -match '^\s*export\s+([A-Z_]+)="(.*)"\s*$') {
		$key = $Matches[1]
		$val = $Matches[2]
		if ($key -eq 'PATH') {
			$val = $val -replace ':\$PATH$', ''
			$env:PATH = "$val;$env:PATH"
		} elseif ($key -ne 'LD_LIBRARY_PATH') {
			Set-Item -Path "env:$key" -Value $val
		}
	}
}

Push-Location (Join-Path $siteDir 'app\public')
try {
	# Предупреждение про php_imagick.dll в сборке PHP от Local безвредно, отфильтровываем.
	& wp @WpArgs 2>&1 | Where-Object { "$_" -notmatch 'php_imagick|^\s*$' } | ForEach-Object { "$_" }
	exit $LASTEXITCODE
} finally {
	Pop-Location
}
