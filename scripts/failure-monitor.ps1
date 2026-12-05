param(
    [string]$Endpoint = "http://127.0.0.1:8083/health/ready",
    [int]$Iterations = 20,
    [int]$IntervalSeconds = 5,
    [string]$Responder = "Assigned Lab 10 responder"
)

$ServiceName = "Laravel Request System Lab 10"
$AlertFile = ".\lab10-evidence\alerts.log"

$failureStreak = 0
$alertSent = $false

Write-Host "LAB 10 FAILURE NOTIFICATION MONITOR"
Write-Host "Service: $ServiceName"
Write-Host "Failure threshold: 2 consecutive failures"
Write-Host "Duplicate suppression: Enabled"
Write-Host "----------------------------------------"

for ($i = 1; $i -le $Iterations; $i++) {
    $timestamp = Get-Date -Format "yyyy-MM-dd HH:mm:ss"

    try {
        $response = Invoke-RestMethod -Uri $Endpoint -Method Get -TimeoutSec 5

        if ($response.status -eq "ready" -and $response.database -eq "connected") {
            Write-Host "[$timestamp] Check $i/$Iterations : HEALTHY"
            $failureStreak = 0

            if ($alertSent) {
                $recovery = "[$timestamp] RECOVERY - $ServiceName is healthy again. Notification suppression reset."
                Add-Content -Path $AlertFile -Value $recovery
                Write-Host $recovery
                $alertSent = $false
            }
        }
        else {
            throw "Unexpected readiness response"
        }
    }
    catch {
        $failureStreak++
        Write-Host "[$timestamp] Check $i/$Iterations : FAILURE ($failureStreak consecutive)"

        if ($failureStreak -ge 2 -and -not $alertSent) {
            $notification = @"
[$timestamp] ALERT
Service: $ServiceName
Observed failure: Two consecutive readiness checks failed
Assigned responder: $Responder
"@
            Add-Content -Path $AlertFile -Value $notification
            Write-Host $notification
            $alertSent = $true
        }
        elseif ($failureStreak -ge 2 -and $alertSent) {
            Write-Host "Duplicate alert suppressed."
        }
    }

    if ($i -lt $Iterations) {
        Start-Sleep -Seconds $IntervalSeconds
    }
}

Write-Host "----------------------------------------"
Write-Host "Monitoring completed."
Write-Host "Alert evidence: $AlertFile"
