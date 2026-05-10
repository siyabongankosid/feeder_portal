try {
    $response = Invoke-RestMethod -Uri "http://127.0.0.1:8000/api/settings" -Headers @{
        Authorization = "Bearer 1|eRdfLtJWhANwRV4fXmAvJI2Ch8p6FfCT8UkDVkqla3087232"
        "ngrok-skip-browser-warning" = "true"
    }
    Write-Output $response
} catch {
    $reader = [System.IO.StreamReader]::new($_.Exception.Response.GetResponseStream())
    Write-Output $reader.ReadToEnd()
}