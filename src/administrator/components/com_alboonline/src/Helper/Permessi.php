<?php
/**
 * @package    Com_Alboonline
 * @author     Eddy Prosperi <eddy.prosperi@protocollicreativi.it>
 * @copyright  2025 Eddy Prosperi
 * @license    GNU General Public License versione 2 o successiva; vedi LICENSE.txt
 * SPDX-License-Identifier: GPL-2.0-or-later
 */

namespace Pcrt\Component\Alboonline\Administrator\Helper;

defined('_JEXEC') or die;

/**
 * Le azioni che l'utente corrente puo' compiere sull'albo: nome dell'azione => consentita o no.
 *
 * E' cio' che restituisce AlboonlineHelper::getActions(). Fino alla 1.2.3 era un CMSObject
 * di Joomla, che la 7.0 toglie. Si legge allo stesso modo, quindi chi gia' scrive
 * `$canDo->get('core.create')` (anche in un override) non deve cambiare nulla.
 *
 * Non e' un Registry di proposito: i nomi delle azioni contengono punti («core.edit.state»)
 * e Registry li tratterebbe come livelli annidati, perdendo proprio quelle sotto «core.edit».
 */
final class Permessi
{
	/** @var array<string, bool> */
	private array $azioni = [];

	public function set(string $azione, bool $consentita): void
	{
		$this->azioni[$azione] = $consentita;
	}

	/**
	 * @param   string  $azione       Nome dell'azione, per esempio «alboonline.publish».
	 * @param   mixed   $predefinito  Restituito se l'azione non e' fra quelle note.
	 *
	 * @return  mixed  true o false per un'azione nota, altrimenti $predefinito.
	 */
	public function get(string $azione, $predefinito = null)
	{
		return $this->azioni[$azione] ?? $predefinito;
	}
}
