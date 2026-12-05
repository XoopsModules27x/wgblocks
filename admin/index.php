<?php

declare(strict_types=1);

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * wgBlocks module for xoops
 *
 * @copyright    2021 XOOPS Project (https://xoops.org)
 * @license      GPL 2.0 or later
 * @package      wgblocks
 * @author       Goffy - Wedega.com - Email:webmaster@wedega.com - Website:https://xoops.wedega.com
 */

use Xoops\ModuleTools\Common;

require_once \dirname(__DIR__) . '/preloads/autoloader.php';
require_once __DIR__ . '/header.php';

// Template Index
$templateMain = 'wgblocks_admin_index.tpl';

// Count elements
$countItems = $itemsHandler->getCount();

// InfoBox Statistics
$adminObject->addInfoBox(\_AM_WGBLOCKS_STATISTICS);
// Info elements
$adminObject->addInfoBoxLine(\sprintf( '<label>' . \_AM_WGBLOCKS_THEREARE_ITEMS . '</label>', $countItems));

// Upload Folders
$folder = [];
$configurator = new Common\Configurator($helper->path());
if ($configurator->uploadFolders) {
    foreach (\array_keys($configurator->uploadFolders) as $i) {
        $folder[] = $configurator->uploadFolders[$i];
    }
}
// Uploads Folders Created
foreach (\array_keys($folder) as $i) {
    $adminObject->addConfigBoxLine($folder[$i], 'folder');
    $adminObject->addConfigBoxLine([$folder[$i], '777'], 'chmod');
}

// Render Index
$GLOBALS['xoopsTpl']->assign('navigation', $adminObject->renderNavigation('index.php'));
// Test Data
if ($helper->getConfig('displaySampleButton')) {
    \xoops_loadLanguage('admin/modulesadmin', 'system');
    require_once \dirname(__DIR__) . '/testdata/index.php';
    $adminObject->addItemButton(\constant('_CO_WGBLOCKS_ADD_SAMPLEDATA'), '__DIR__ . /../../testdata/index.php?op=load');
    $adminObject->addItemButton(\constant('_CO_WGBLOCKS_SAVE_SAMPLEDATA'), '__DIR__ . /../../testdata/index.php?op=save');
//    $adminObject->addItemButton(\constant('_CO_WGBLOCKS_EXPORT_SCHEMA'), '__DIR__ . /../../testdata/index.php?op=exportschema', 'add');
    $GLOBALS['xoopsTpl']->assign('buttons', $adminObject->renderButton('left'));
}
$GLOBALS['xoopsTpl']->assign('index', $adminObject->renderIndex());
// End Test Data
require_once __DIR__ . '/footer.php';
