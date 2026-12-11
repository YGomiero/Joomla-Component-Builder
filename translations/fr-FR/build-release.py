"""Rebuild the installable French supplement from the versioned source folders."""
from pathlib import Path
import sys,zipfile,xml.etree.ElementTree as ET,shutil,hashlib
base=Path(__file__).resolve().parent
source=(base/sys.argv[1]).resolve()
if source.parent!=base:raise SystemExit('Choose a version folder next to this script')
version=ET.parse(source/'language/files_jcb_fr_fr.xml').getroot().findtext('version')
jcb=source.name
out=base/'dist';out.mkdir(exist_ok=True)
def archive(folder,name):
 with zipfile.ZipFile(out/name,'w',zipfile.ZIP_DEFLATED) as z:
  for p in sorted(folder.rglob('*')):
   if p.is_file():z.write(p,p.relative_to(folder))
language=f'JCB-{jcb}-fr-FR-{version}.zip';plugin=f'plg_system_jcbfrdocs-{version}.zip'
archive(source/'language',language);archive(source/'plugin',plugin)
manifest=ET.Element('extension',{'type':'package','method':'upgrade','version':'6.0'})
for k,v in {'name':'pkg_jcb_fr_fr','packagename':'jcb_fr_fr','version':version,'author':'Yann Gomiero','license':'GNU General Public License version 2 or later','description':f'Complément français communautaire pour JCB {jcb} exactement.'}.items():ET.SubElement(manifest,k).text=v
files=ET.SubElement(manifest,'files')
ET.SubElement(files,'file',{'type':'file','id':'files_jcb_fr_fr'}).text=language
ET.SubElement(files,'file',{'type':'plugin','id':'jcbfrdocs','group':'system'}).text=plugin
with zipfile.ZipFile(out/f'pkg-JCB-fr-FR-{version}.zip','w',zipfile.ZIP_DEFLATED) as z:
 z.writestr('pkg_jcb_fr_fr.xml',ET.tostring(manifest,encoding='utf-8',xml_declaration=True))
 for name in [language,plugin]:z.write(out/name,name)
print('Created',out/f'pkg-JCB-fr-FR-{version}.zip')
