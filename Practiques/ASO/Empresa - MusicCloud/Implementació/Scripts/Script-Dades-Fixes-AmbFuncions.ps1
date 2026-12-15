# ================================================================================
# Script per crear, on tant el nom de la OU com la ruta son fixes amb funcions.
# ================================================================================
function NovaOu {
	[CmdletBinding()]
	param (
		[Parameter(Mandatory = $true)]
		[string]$NomOU,
		
		[Parameter(Mandatory = $true)]
		[string]$RutaOU,
		
	)
	try {
		New-ADOrganizationalUnit -Name $NomOU -Path $RutaOU -ProtectedFromAcidentalDeletion $false -ErrorAction Stop
		Write-Host "S'ha creat correctament la OU de manera fixa."
	}
	catch {
		Write-Error "Erro en crear la OU '$NomOU' a '$RutaOU': $($_.Exception.Message)"
	}
}

NovaOu -NomOU "OUFuncions" -RutaOU "OU=MusicCloud,DC=musiccloud,DC=local"