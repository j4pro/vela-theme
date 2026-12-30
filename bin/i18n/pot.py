import re,sys,json
def parse(path):
    entries=[];cur={'refs':[]};key=None
    def flush():
        if 'msgid' in cur and cur['msgid']!='': entries.append(dict(cur))
    for line in open(path,encoding='utf-8'):
        line=line.rstrip('\n')
        if line.startswith('#:'):
            if 'msgid' in cur: flush(); cur.clear(); cur['refs']=[]
            cur.setdefault('refs',[]).extend(line[2:].split())
        elif line.startswith('#.'):
            if 'msgid' in cur: flush(); cur.clear(); cur['refs']=[]
            cur['comment']=line[2:].strip()
        elif re.match(r'^(msgctxt|msgid|msgid_plural|msgstr(\[\d\])?) ',line):
            k,v=line.split(' ',1); key=k
            if k=='msgctxt' and 'msgid' in cur: flush(); r=[]; cur.clear(); cur['refs']=[]
            cur[k]=json.loads(v)
        elif line.startswith('"') and key:
            cur[key]+=json.loads(line)
        elif line.strip()=='' :
            if 'msgid' in cur: flush(); cur.clear(); cur['refs']=[]
            key=None
    if 'msgid' in cur: flush()
    return entries
if __name__=='__main__':
    for e in parse(sys.argv[1]):
        print(e['refs'][0] if e['refs'] else '-', '|', e.get('msgctxt',''), '|', e['msgid'], '|', e.get('msgid_plural',''))
