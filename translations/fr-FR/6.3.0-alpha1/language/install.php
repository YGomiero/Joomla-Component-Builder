<?php
/** French community language files for JCB 6.3.0-alpha1. GPL-2.0-or-later. */
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

class files_jcb_fr_frInstallerScript
{
    public function preflight($type, $parent): bool
    {
        if ($type === 'uninstall') {
            return true;
        }

        if (version_compare(JVERSION, '6.0', '<') || version_compare(JVERSION, '7.0', '>=')) {
            throw new RuntimeException('Ce pack expérimental est réservé à Joomla 6.');
        }

        if (!is_file(JPATH_ADMINISTRATOR . '/language/fr-FR/langmetadata.xml')) {
            throw new RuntimeException('Installez d’abord la langue française de Joomla pour l’administration.');
        }

        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $query = $db->createQuery()
            ->select($db->quoteName('manifest_cache'))
            ->from($db->quoteName('#__extensions'))
            ->where($db->quoteName('element') . ' = ' . $db->quote('com_componentbuilder'))
            ->where($db->quoteName('type') . ' = ' . $db->quote('component'));
        $manifest = json_decode((string) $db->setQuery($query)->loadResult(), true);

        if (($manifest['version'] ?? '') !== '6.3.0-alpha1') {
            throw new RuntimeException('Ce pack correspond exactement à JCB 6.3.0-alpha1. Installez cette version ou utilisez un pack adapté à votre version.');
        }

        return true;
    }
}
