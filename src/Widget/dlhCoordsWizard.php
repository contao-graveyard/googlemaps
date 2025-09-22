<?php

declare(strict_types=1);

/**
 * dlh_googlemaps
 * Extension for Contao Open Source CMS (contao.org).
 *
 * Copyright (c) 2014 de la Haye
 *
 * @see    http://delahaye.de
 * @license http://www.gnu.org/licenses/lgpl-3.0.html LGPL
 */

/**
 * Run in a custom namespace, so the class can be replaced.
 */

namespace ContaoGraveyard\GoogleMapsBundle\widgets;

use Contao\Cache;
use Contao\DataContainer;
use Contao\Environment;
use Contao\File;
use Contao\Image;
use Contao\Input;
use Contao\Message;
use Contao\StringUtil;
use Contao\System;
use Contao\Versions;
use Contao\Widget;

/**
 * Class CoordsWizard.
 *
 * Based on the ListWizard class by Leo Feyer.
 * @copyright  Leo Feyer 2005-2014
 */
class dlhCoordsWizard extends Widget
{
    /**
     * Submit user input.
     * @var bool
     */
    protected $blnSubmitInput = true;

    /**
     * Template.
     * @var string
     */
    protected $strTemplate = 'be_widget';

    /**
     * Add specific attributes.
     * @param string $strKey
     */
    #[\Override]
    public function __set($strKey, $varValue): void
    {
        switch ($strKey) {
            case 'maxlength':
                if ($varValue > 0) {
                    $this->arrAttributes['maxlength'] = $varValue;
                }
                break;

            default:
                parent::__set($strKey, $varValue);
                break;
        }
    }

    /**
     * Trim values.
     */
    #[\Override]
    public function validator($varInput)
    {
        if (\is_array($varInput)) {
            return parent::validator($varInput);
        }

        return parent::validator(trim((string) $varInput));
    }

    /**
     * Generate the widget and return it as string.
     * @return string
     */
    public function generate()
    {
        $arrButtons = ['copy', 'drag', 'up', 'down', 'delete'];
        $strCommand = 'cmd_' . $this->strField;

        // Change the order
        if (Input::get($strCommand) && is_numeric(Input::get('cid')) && Input::get('id') === $this->currentRecord) {
            $this->import('Database');

            switch (Input::get($strCommand)) {
                case 'copy':
                    $this->varValue = array_duplicate($this->varValue, Input::get('cid'));
                    break;

                case 'up':
                    $this->varValue = array_move_up($this->varValue, Input::get('cid'));
                    break;

                case 'down':
                    $this->varValue = array_move_down($this->varValue, Input::get('cid'));
                    break;

                case 'delete':
                    $this->varValue = array_delete($this->varValue, Input::get('cid'));
                    break;
            }

            $this->Database->prepare('UPDATE ' . $this->strTable . ' SET ' . $this->strField . '=? WHERE id=?')
                           ->execute(serialize($this->varValue), $this->currentRecord)
            ;

            $this->redirect(preg_replace('/&(amp;)?cid=[^&]*/i', '', (string) preg_replace('/&(amp;)?' . preg_quote($strCommand, '/') . '=[^&]*/i', '', (string) Environment::get('request'))));
        }

        // Make sure there is at least an empty array
        if (!\is_array($this->varValue) || empty($this->varValue)) {
            $this->varValue = [''];
        }

        // Initialize the tab index
        if (!Cache::has('tabindex')) {
            Cache::set('tabindex', 1);
        }

        $tabindex = Cache::get('tabindex');
        $return = '<ul id="ctrl_' . $this->strId . '" class="tl_listwizard" data-tabindex="' . $tabindex . '">';

        // Add input fields
        for ($i = 0, $c = \count($this->varValue); $i < $c; ++$i) {
            $return .= '
    <li><input type="text" name="' . $this->strId . '[]" class="tl_text" tabindex="' . $tabindex++ . '" value="' . StringUtil::specialchars($this->varValue[$i]) . '"' . $this->getAttributes() . '> ';

            // Add buttons
            foreach ($arrButtons as $button) {
                $class = $button === 'up' || $button === 'down' ? ' class="button-move"' : '';

                if ($button === 'drag') {
                    $return .= Image::getHtml('drag.gif', '', 'class="drag-handle" title="' . $GLOBALS['TL_LANG']['MSC']['move'] . '"');
                } else {
                    $return .= '<a href="' . $this->addToUrl('&amp;' . $strCommand . '=' . $button . '&amp;cid=' . $i . '&amp;id=' . $this->currentRecord) . '"' . $class . ' title="' . StringUtil::specialchars($GLOBALS['TL_LANG']['MSC']['lw_' . $button]) . '" onclick="Backend.listWizard(this,\'' . $button . '\',\'ctrl_' . $this->strId . '\');return false">' . Image::getHtml($button . '.gif', $GLOBALS['TL_LANG']['MSC']['lw_' . $button], 'class="tl_listwizard_img"') . '</a> ';
                }
            }

            $return .= '</li>';
        }

        // Store the tab index
        Cache::set('tabindex', $tabindex);

        return $return . '
  </ul>';
    }

    /**
     * Return a form to choose a CSV file and import it.
     * @return string
     */
    public function importList(DataContainer $dc)
    {
        if (Input::get('key') !== 'list') {
            return '';
        }

        $this->import(BackendUser::class, 'User');
        $class = $this->User->uploader;

        // See #4086
        if (!class_exists($class)) {
            $class = 'FileUpload';
        }

        $objUploader = new $class();

        // Import CSS
        if (Input::post('FORM_SUBMIT') === 'tl_list_import') {
            $arrUploaded = $objUploader->uploadTo('system/tmp');

            if (empty($arrUploaded)) {
                Message::addError($GLOBALS['TL_LANG']['ERR']['all_fields']);
                $this->reload();
            }

            $this->import('Database');
            $arrList = [];

            foreach ($arrUploaded as $strCsvFile) {
                $objFile = new File($strCsvFile, true);

                if ($objFile->extension !== 'csv') {
                    Message::addError(\sprintf($GLOBALS['TL_LANG']['ERR']['filetype'], $objFile->extension));
                    continue;
                }

                // Get separator
                $strSeparator = match (Input::post('separator')) {
                    'semicolon' => ';',
                    'tabulator' => "\t",
                    'linebreak' => "\n",
                    default => ',',
                };

                $resFile = $objFile->handle;

                while (($arrRow = @fgetcsv($resFile, null, $strSeparator)) !== false) {
                    $arrList = array_merge($arrList, $arrRow);
                }
            }

            $objVersions = new Versions($dc->table, Input::get('id'));
            $objVersions->create();

            $this->Database->prepare('UPDATE ' . $dc->table . ' SET multiCoords=? WHERE id=?')
                           ->execute(serialize($arrList), Input::get('id'))
            ;

            System::setCookie('BE_PAGE_OFFSET', 0, 0);
            $this->redirect(str_replace('&key=list', '', Environment::get('request')));
        }

        // Return form
        return '
<div id="tl_buttons">
<a href="' . StringUtil::ampersand(str_replace('&key=list', '', Environment::get('request'))) . '" class="header_back" title="' . StringUtil::specialchars($GLOBALS['TL_LANG']['MSC']['backBTTitle']) . '" accesskey="b">' . $GLOBALS['TL_LANG']['MSC']['backBT'] . '</a>
</div>

<h2 class="sub_headline">' . $GLOBALS['TL_LANG']['MSC']['lw_import'][1] . '</h2>
' . Message::generate() . '
<form action="' . StringUtil::ampersand(Environment::get('request'), true) . '" id="tl_list_import" class="tl_form" method="post" enctype="multipart/form-data">
<div class="tl_formbody_edit">
<input type="hidden" name="FORM_SUBMIT" value="tl_list_import">
<input type="hidden" name="REQUEST_TOKEN" value="' . System::getContainer()->get('contao.csrf.token_manager')->getDefaultTokenValue() . '">
<input type="hidden" name="MAX_FILE_SIZE" value="' . $GLOBALS['TL_CONFIG']['maxFileSize'] . '">

<div class="tl_tbox">
  <h3><label for="separator">' . $GLOBALS['TL_LANG']['MSC']['separator'][0] . '</label></h3>
  <select name="separator" id="separator" class="tl_select" onfocus="Backend.getScrollOffset()">
    <option value="linebreak">' . $GLOBALS['TL_LANG']['MSC']['linebreak'] . '</option>
    <option value="semicolon">' . $GLOBALS['TL_LANG']['MSC']['semicolon'] . '</option>
    <option value="tabulator">' . $GLOBALS['TL_LANG']['MSC']['tabulator'] . '</option>
  </select>' . ($GLOBALS['TL_LANG']['MSC']['separator'][1] !== '' ? '
  <p class="tl_help tl_tip">' . $GLOBALS['TL_LANG']['MSC']['separator'][1] . '</p>' : '') . '
  <h3>' . $GLOBALS['TL_LANG']['MSC']['source'][0] . '</h3>' . $objUploader->generateMarkup() . (isset($GLOBALS['TL_LANG']['MSC']['source'][1]) ? '
  <p class="tl_help tl_tip">' . $GLOBALS['TL_LANG']['MSC']['source'][1] . '</p>' : '') . '
</div>

</div>

<div class="tl_formbody_submit">

<div class="tl_submit_container">
  <input type="submit" name="save" id="save" class="tl_submit" accesskey="s" value="' . StringUtil::specialchars($GLOBALS['TL_LANG']['MSC']['lw_import'][0]) . '">
</div>

</div>
</form>';
    }
}
