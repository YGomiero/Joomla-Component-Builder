<?php
defined('_JEXEC') or die;
use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\CMS\Factory;
class PlgSystemJcbfrdocs extends CMSPlugin
{
 public function onAfterRender(): void
 {
  $app=Factory::getApplication();
  if (!$app->isClient('administrator') || $app->getInput()->getCmd('option')!=='com_componentbuilder' || $app->getInput()->getCmd('view')!=='componentbuilder' || !str_starts_with($app->getLanguage()->getTag(),'fr-')) return;
  $body=str_replace(['path=joomengine.jcb-documentation.refs.heads.master.english.README','path=joomengine.jcb-documentation.refs.heads.master.french.README'],'path=YGomiero.jcb-documentation.refs.heads.french-docs.french.README',$app->getBody());
  $body=str_replace('administrator/components/com_componentbuilder/README.txt','plugins/system/jcbfrdocs/README-fr.txt',$body);
  foreach (['notice_board'=>'Tableau d’annonces','readme'=>'Lisez-moi'] as $panel=>$label) {
   $body=preg_replace_callback('~<joomla-tab-element\\b[^>]*>~u',static function($m) use ($panel,$label) {
    if (!str_contains($m[0],'id="'.$panel.'"')) return $m[0];
    return preg_replace('~\\bname="[^"]*"~u','name="'.htmlspecialchars($label,ENT_QUOTES,'UTF-8').'"',$m[0]);
   },$body);
   $pattern='~(<button\\b[^>]*aria-controls="'.preg_quote($panel,'~').'"[^>]*>)[^<]*(</button>)~u';
   $body=preg_replace_callback($pattern,static fn($m)=>$m[1].htmlspecialchars($label,ENT_QUOTES,'UTF-8').$m[2],$body);
  }
  $app->setBody($body);
 }
}
