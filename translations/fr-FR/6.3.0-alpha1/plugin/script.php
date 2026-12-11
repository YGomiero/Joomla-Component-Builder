<?php
defined('_JEXEC') or die;
use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;
class plgSystemJcbfrdocsInstallerScript
{
 public function preflight($type,$parent): bool
 {
  if($type==='uninstall')return true;
  $db=Factory::getContainer()->get(DatabaseInterface::class);
  $q=$db->createQuery()->select('manifest_cache')->from('#__extensions')->where("element='com_componentbuilder' AND type='component'");
  $m=json_decode($db->setQuery($q)->loadResult(),true);
  if(($m['version']??'')!=='6.3.0-alpha1')throw new RuntimeException('Cette intégration est réservée à JCB 6.3.0-alpha1.');
  return true;
 }
 private function translate(bool $restore): void
 {
  $db=Factory::getContainer()->get(DatabaseInterface::class);
  $dir=JPATH_PLUGINS.'/system/jcbfrdocs';
  $en=json_decode(file_get_contents($dir.'/help-source.json'),true);
  $fr=json_decode(file_get_contents($dir.'/help-fr.json'),true);
  $count=0;$db->transactionStart();
  try{
   foreach($en as $i=>$source){
    $expected=$restore?$fr[$i]:$source;$target=$restore?$source:$fr[$i];
    $q=$db->createQuery()->select(['id','title','content'])->from('#__componentbuilder_help_document')->where('id='.(int)$source['id']);
    $current=$db->setQuery($q)->loadAssoc();
    if(!$current || $current['title']!==$expected['title'] || $current['content']!==$expected['content'])continue;
    $q=$db->createQuery()->update('#__componentbuilder_help_document')->set('title='.$db->quote($target['title']))->set('content='.$db->quote($target['content']))->where('id='.(int)$source['id']);
    $db->setQuery($q)->execute();$count++;
   }
   $db->transactionCommit();
  }catch(\Throwable $e){$db->transactionRollback();throw $e;}
  Factory::getApplication()->enqueueMessage($count.' documents d’aide '.($restore?'restaurés en anglais':'traduits en français').'. Les fiches personnalisées sont conservées.');
 }
 public function postflight($type,$parent): void
 {
  if($type==='uninstall')return;
  $this->translate(false);
  $db=Factory::getContainer()->get(DatabaseInterface::class);
  $q=$db->createQuery()->update('#__extensions')->set('enabled=1')->where("element='jcbfrdocs' AND folder='system' AND type='plugin'");$db->setQuery($q)->execute();
 }
 public function uninstall($parent): void {$this->translate(true);}
}
