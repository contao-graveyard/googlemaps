<?php

declare(strict_types=1);

namespace ContaoGraveyard\GoogleMapsBundle\Widget;

use Contao\DataContainer;
use Contao\Environment;
use Contao\File;
use Contao\Input;
use Contao\Message;
use Contao\StringUtil;
use Contao\System;
use Contao\Versions;
use Contao\Widget;

class CoordinatesWizard extends Widget
{
    public function generate(): void
    {
    }

    /**
     * Return a form to choose a CSV file and import it.
     */
    public function importList(DataContainer $dc): string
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
            $this->redirect(str_replace('&key=list', '', (string) Environment::get('request')));
        }

        // Return form
        return '
<div id="tl_buttons">
<a href="' . StringUtil::ampersand(str_replace('&key=list', '', (string) Environment::get('request'))) . '" class="header_back" title="' . StringUtil::specialchars($GLOBALS['TL_LANG']['MSC']['backBTTitle']) . '" accesskey="b">' . $GLOBALS['TL_LANG']['MSC']['backBT'] . '</a>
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
