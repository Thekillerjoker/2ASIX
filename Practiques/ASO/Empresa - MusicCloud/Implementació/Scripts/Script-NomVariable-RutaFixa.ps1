# ============================================================================
# Script per crear OUs, on el nom  de la OU és variable però la ruta és fixa.
# ============================================================================

Import-Module ActiveDirectory

# Indiquem el nom de la ou que volem crear en una variable
$NomOUs = "DepartamentProva1", "DepartamentProva2"

foreach ($nomOU in $NomOUs) {
    New-ADOrganizationalUnit -Name $nomOU -Path "OU=MusicCloud,DC=musiccloud,DC=local" -ProtectedFromAccidentalDeletion $false
    Write-Host "[+] S'ha creat la OU '$nomOU' a OU=MusicCloud,DC=musiccloud,DC=local correctament."
}
