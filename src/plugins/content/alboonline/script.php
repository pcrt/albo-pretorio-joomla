<?php
/**
 * @package    Pcrt.Plugin
 * @subpackage Content.Alboonline
 * @author     Eddy Prosperi <eddy.prosperi@protocollicreativi.it>
 * @copyright  2026 Eddy Prosperi
 * @license    GNU General Public License versione 2 o successiva; vedi LICENSE.txt
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

defined('_JEXEC') or die;

use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScriptInterface;

// Lo script restituisce l'oggetto da usare (InstallerScriptInterface): la classe con il nome
// convenzionale, cercata da Joomla, e' una forma deprecata che la 7.0 non esegue piu'.
return new class () implements InstallerScriptInterface {
	public function install(InstallerAdapter $parent): bool
	{
		return true;
	}

	public function update(InstallerAdapter $parent): bool
	{
		return true;
	}

	public function uninstall(InstallerAdapter $parent): bool
	{
		return true;
	}

	public function preflight(string $type, InstallerAdapter $parent): bool
	{
		return true;
	}

	public function postflight(string $type, InstallerAdapter $parent): bool
	{
		$this->regenerateNamespaceMap();
		return true;
	}

	private function regenerateNamespaceMap()
	{
		try
		{
			if (class_exists('JNamespacePsr4Map'))
			{
				$map = new \JNamespacePsr4Map();
				$map->create();
				return;
			}

			if (file_exists(JPATH_LIBRARIES . '/namespacemap.php'))
			{
				require_once JPATH_LIBRARIES . '/namespacemap.php';

				if (class_exists('JNamespacePsr4Map'))
				{
					$map = new \JNamespacePsr4Map();
					$map->create();
				}
			}
		}
		catch (\Throwable $e)
		{
			// Namespace map will be regenerated on next page load
		}
	}
};
