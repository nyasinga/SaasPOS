# PowerShell script to enable SaaS mode for LIMS-POS
# Run this script from the project root directory

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  LIMS-POS SaaS Mode Enable Script" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check if .env file exists
if (-not (Test-Path ".env")) {
    Write-Host "ERROR: .env file not found!" -ForegroundColor Red
    Write-Host "Please create a .env file from .env.example first." -ForegroundColor Yellow
    exit 1
}

Write-Host "[1/5] Checking .env file..." -ForegroundColor Yellow

# Read .env file
$envContent = Get-Content ".env" -Raw

# Check if LANDLORD_DB_DATABASE is already set
if ($envContent -match "LANDLORD_DB_DATABASE=") {
    Write-Host "  -> LANDLORD_DB_DATABASE is already configured" -ForegroundColor Green
    $currentValue = ($envContent -split "LANDLORD_DB_DATABASE=")[1] -split "`n|`r" | Select-Object -First 1
    Write-Host "     Current value: $currentValue" -ForegroundColor Gray
} else {
    Write-Host "[2/5] Adding SaaS configuration to .env..." -ForegroundColor Yellow
    
    # Get database credentials from existing .env
    $dbHost = if ($envContent -match "DB_HOST=([^`r`n]+)") { $matches[1] } else { "127.0.0.1" }
    $dbPort = if ($envContent -match "DB_PORT=([^`r`n]+)") { $matches[1] } else { "3306" }
    $dbUser = if ($envContent -match "DB_USERNAME=([^`r`n]+)") { $matches[1] } else { "root" }
    $dbPass = if ($envContent -match "DB_PASSWORD=([^`r`n]+)") { $matches[1] } else { "" }
    
    # Add SaaS configuration
    $saasConfig = @"

# ========================================
# SaaS Mode Configuration
# ========================================
# Enable SaaS Mode (REQUIRED - This enables SaaS functionality)
LANDLORD_DB_DATABASE=lims_landlord

# Landlord Database Configuration (Optional - will use main DB credentials if not set)
LANDLORD_DB_HOST=$dbHost
LANDLORD_DB_PORT=$dbPort
LANDLORD_DB_USERNAME=$dbUser
LANDLORD_DB_PASSWORD=$dbPass

# Central Domain (Optional - defaults to 'yourapp.com')
# Change this to your actual domain
CENTRAL_DOMAIN=yourapp.com

# Tenant Database Prefix (Optional - defaults to 'tenant_')
TENANT_DB_PREFIX=tenant_

# Free Trial Limit (Optional)
FREE_TRIAL_LIMIT=14
"@
    
    # Append to .env file
    Add-Content -Path ".env" -Value $saasConfig
    Write-Host "  -> SaaS configuration added to .env" -ForegroundColor Green
}

Write-Host "[3/5] Clearing application cache..." -ForegroundColor Yellow
php artisan config:clear | Out-Null
php artisan cache:clear | Out-Null
php artisan route:clear | Out-Null
Write-Host "  -> Cache cleared" -ForegroundColor Green

Write-Host "[4/5] Verifying landlord database connection..." -ForegroundColor Yellow
$dbCheck = php artisan tinker --execute="try { DB::connection('landlord')->getPdo(); echo 'OK'; } catch (Exception `$e) { echo 'ERROR: ' . `$e->getMessage(); }" 2>&1
if ($dbCheck -match "OK") {
    Write-Host "  -> Landlord database connection successful" -ForegroundColor Green
} else {
    Write-Host "  -> WARNING: Could not connect to landlord database" -ForegroundColor Yellow
    Write-Host "     You may need to create the database manually:" -ForegroundColor Yellow
    Write-Host "     CREATE DATABASE lims_landlord CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" -ForegroundColor Gray
}

Write-Host "[5/5] Checking landlord migrations..." -ForegroundColor Yellow
$migrationCheck = php artisan migrate:status --path=database/migrations/landlord --database=landlord 2>&1 | Select-String -Pattern "Ran|Pending"
if ($migrationCheck -match "Ran") {
    Write-Host "  -> Landlord migrations have been run" -ForegroundColor Green
} else {
    Write-Host "  -> Running landlord migrations..." -ForegroundColor Yellow
    php artisan migrate --path=database/migrations/landlord --database=landlord
    if ($LASTEXITCODE -eq 0) {
        Write-Host "  -> Migrations completed successfully" -ForegroundColor Green
    } else {
        Write-Host "  -> ERROR: Migration failed" -ForegroundColor Red
    }
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  SaaS Mode Setup Complete!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next Steps:" -ForegroundColor Yellow
Write-Host "1. Update CENTRAL_DOMAIN in .env to your actual domain" -ForegroundColor White
Write-Host "2. Set up DNS wildcard: *.yourdomain.com -> your server IP" -ForegroundColor White
Write-Host "3. Configure SSL certificate for subdomains" -ForegroundColor White
Write-Host "4. Test tenant creation using: php artisan tinker" -ForegroundColor White
Write-Host ""
Write-Host "For detailed instructions, see ENABLE_SAAS.md" -ForegroundColor Gray
Write-Host ""

