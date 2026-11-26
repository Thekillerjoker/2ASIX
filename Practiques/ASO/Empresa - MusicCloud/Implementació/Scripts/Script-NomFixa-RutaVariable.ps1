# ============================================================================
# Script per crear OUs, on el nom  de la OU és fix però la ruta és variable.
# ============================================================================

Import-Module ActiveDirectory
$RutaOU = "OU=MusicCloud,DC=musiccloud,DC=local"

New-ADOranizationalUnit -Name "DeptFix1" -Path $RutaOU -ProtectedFromAccidentalDeletion $false
Write-Host "S'ha creat correctament la OU a '$RutaOU'."