import json,sys,re,html as H,ssl,urllib.request,urllib.parse,concurrent.futures as cf,random
URL='https://continuitycareservices.local/resources/which-care/'
ctx=ssl.create_default_context(); ctx.check_hostname=False; ctx.verify_mode=ssl.CERT_NONE
PH={'within days':'We don’t rush care into place','end: call us':'At a time like this','starting point':'A starting point, not a decision','rough idea':'A rough idea to think with','health needs':'Care for health needs is worked out','planning: no rush':'There’s no rush','That’s fine':'That’s fine. Not knowing','child:':'We support children','unknown condition':'We don’t have a page about every condition','pro':'We take referrals','switch':'If the care you have','urgent':'call 999 now','out':'Our carers look after people'}
def t(x): return H.unescape(re.sub(r'<[^>]+>','',x)).strip()
def post(a,conds):
    f=[('found','1')]
    for k,v in a.items():
        if isinstance(v,list): f+=[(k+'[]',x) for x in v]
        else: f.append((k,v))
    f+=[('conds[]',c) for c in (conds or [])]
    r=urllib.request.urlopen(urllib.request.Request(URL,data=urllib.parse.urlencode(f).encode()),context=ctx,timeout=60)
    return r.read().decode()
def check(item):
    key,v=item; s=json.loads(key.split(' | conditions:')[0]); a=v['example']
    # PHP json gives single answers as strings and multis as lists
    try: page=post(a,v.get('conds'))
    except Exception as e: return key,['HTTP '+str(e)],None
    m=re.search(r'id="care-finder-result".*?class="care-finder-result__foot"',page,re.S)
    if not m: return key,['no result block'],None
    r=m.group(0); errs=[]
    led=re.findall(r'<p class="ccs-lede">(.*?)</p>',r,re.S)
    tiles=re.findall(r'services--tiles.*?</ul>',r,re.S)
    slugs=re.findall(r'href="[^"]*/([a-z-]+)/"',tiles[0]) if tiles else []
    if ', '.join(slugs)!=s['services']: errs.append(f"services {slugs} != {s['services']}")
    if ('data-ccs-finder-email' in r)!=bool(s['email']): errs.append('email mismatch')
    EL={'estimate':'The care, the estimate and how we worked it out','paid for':'The care that may fit and how it can be paid for','worth knowing':'The care that may fit and what’s worth knowing'}
    if s['email'] and EL[s['email']] not in H.unescape(r): errs.append('email lede mismatch')
    if s.get('lede2'):
        ph2='A rough idea to think with' if s['lede2'].startswith('rough') else 'Care for health needs is worked out'
        if not any(ph2 in t(x) for x in led[1:]): errs.append('second line missing')
    if ('care-finder-result__book' in page)!=s['book']: errs.append('book mismatch')
    fold='How we worked it out' in r
    if fold!=(s['cost'] in ('weekly figure','hourly rates only')): errs.append('cost fold mismatch')
    h=t(re.search(r'<h2[^>]*>(.*?)</h2>',r,re.S).group(1))
    if s['head']=='[first care], around [£] a week':
        if not re.search(r', around £[\d,]+( to £[\d,]+)? a week$',h): errs.append('head '+h)
    elif s['head']=='[first care] may fit':
        if not h.endswith(' may fit'): errs.append('head '+h)
    elif h!=s['head']: errs.append(f"head {h!r} != {s['head']!r}")
    first=t(led[0]) if led else ''
    ph=next((p for k,p in PH.items() if s['lede'].startswith(k)),None)
    if ph and ph not in first: errs.append('lede: '+first[:90])
    return key,errs,{'head':h,'lede':first}
if __name__=='__main__':
    shapes=json.load(open(sys.argv[1])); shapes=shapes.get('shapes',shapes)
    items=list(shapes.items())
    if len(sys.argv)>3: random.seed(1); items=random.sample(items,int(sys.argv[3]))
    if len(sys.argv)>4: items=[i for i in shapes.items() if sys.argv[4] in json.dumps(i[1]['problems'])]+items
    out={}; bad=0
    with cf.ThreadPoolExecutor(int(sys.argv[2])) as ex:
        for n,(k,errs,seen) in enumerate(ex.map(check,items),1):
            out[k]={'errs':errs,'seen':seen}
            if errs: bad+=1
            if n%2000==0: print(n,'done',bad,'mismatches',flush=True)
    print('rendered',len(items),'mismatches',bad)
    json.dump(out,open(sys.argv[1].replace('.json','_rendered.json'),'w'),ensure_ascii=False)
