
DECLARE @firstdate as date
DECLARE @seconddate as date
DECLARE @momentaldate as date
SET @firstdate =  '2025-07-25'
SET @seconddate= '2025-08-25'

SELECT 
operatori.Sifra_Oper as 'Shifra e Arkatares',
promet.Sifra_Oe,
Operatori.Ime_Oper as 'Emri Arkatares', 



--shitjet apos prej arkes
sum( spromet.Kolic * spromet.Cena - iif( spromet.Popust=0 , 0 , spromet.Kolic * spromet.Cena * iif( spromet.Popust = 0 , 1 , spromet.Popust/100))) as 'Shitjet Apos ne vlere Euro',

--nr transaksioneve prej arkes
count(case SPromet.Rbr when 1 then 1 else null end) as 'Nr. Trans. te shitjeve Apos',

--shitjet qe e kan skanu loyalty
sum(case when promet.OpisAdr like 'klub%' then
spromet.Kolic * spromet.Cena - iif( spromet.Popust=0 , 0 , spromet.Kolic * spromet.Cena * iif( spromet.Popust = 0 , 1 , spromet.Popust/100))
else 0 end) as 'Vlera euro Trans. te skanuara Loyalty',

--nr transaksioneve qe kan skanu loyalty
count(iif(SPromet.rbr = 1 ,iif(Promet.OpisAdr like 'KLUB-%' , 0, null) , null)) as 'Nr. Trans. te skanuara Loyalty' ,-- numrin e transaksioneve Loyalty

SkanimetEKartelesTePikes = (SELECT 
count(
Case
When sprom.OpisAdh = '2003905068098'  then 1 --1
When sprom.OpisAdh = '2005316158788'  then 1 --2
When sprom.OpisAdh = '2003089092162'  then 1 --3
When sprom.OpisAdh = '2006061783478'  then 1 --4
When sprom.OpisAdh = '2001208613977'  then 1 --5
When sprom.OpisAdh = '2001290167792'  then 1 --6
When sprom.OpisAdh = '2009606943306'  then 1 --7
When sprom.OpisAdh = '2006995709469'  then 1 --8
When sprom.OpisAdh = '2007088514557'  then 1 --9
When sprom.OpisAdh = '2004953371314'  then 1 --10
When sprom.OpisAdh = '2003580381529'  then 1 --11
When sprom.OpisAdh = '2001709778243'  then 1 --12
When sprom.OpisAdh = '2005733978792'  then 1 --13
When sprom.OpisAdh = '2009121527449'  then 1 --14
When sprom.OpisAdh = '2001342753492'  then 1 --15
When sprom.OpisAdh = '2009422918489'  then 1 --16
When sprom.OpisAdh = '2005660937398'  then 1 --17
When sprom.OpisAdh = '2005017824029'  then 1 --18
When sprom.OpisAdh = '2005547591248'  then 1 --19
When sprom.OpisAdh = '2005943466195'  then 1 --20
When sprom.OpisAdh = '2007000705667'  then 1 --21
When sprom.OpisAdh = '2002010391787'  then 1 --22
When sprom.OpisAdh = '2005370132359'  then 1 --23
When sprom.OpisAdh = '2007021990929'  then 1 --24
When sprom.OpisAdh = '2006478247372'  then 1 --25
When sprom.OpisAdh = '2001238343295'  then 1 --26
When sprom.OpisAdh = '2009163771190'  then 1 --27
When sprom.OpisAdh = '2002896494831'  then 1 --28
When sprom.OpisAdh = '2009151630423'  then 1 --29
When sprom.OpisAdh = '2006547984252'  then 1 --30
When sprom.OpisAdh = '2008002221322'  then 1 --34
When sprom.OpisAdh = '2002462386225'  then 1 --35
When sprom.OpisAdh = '2002731701711'  then 1 --36
When sprom.OpisAdh = '2001632614915'  then 1 --37
When sprom.OpisAdh = '2001254308278'  then 1 --38
When sprom.OpisAdh = '2005845122311'  then 1 --39
When sprom.OpisAdh = '2001211962246'  then 1 --40
When sprom.OpisAdh = '2005709846018'  then 1 --41
When sprom.OpisAdh = '2004604890058'  then 1 --42
When sprom.OpisAdh = '2003941433195'  then 1 --43
When sprom.OpisAdh = '2006017439213'  then 1 --44
When sprom.OpisAdh = '2003660612819'  then 1 --45
When sprom.OpisAdh = '2007498050249'  then 1 --46
When sprom.OpisAdh = '2005175798217'  then 1 --47
When sprom.OpisAdh = '2009793522643'  then 1 --49
When sprom.OpisAdh = '2004381358352'  then 1 --50
When sprom.OpisAdh = '2007466038866'  then 1 --51
When sprom.OpisAdh = '2008841729669'  then 1 --52
When sprom.OpisAdh = '2002993876530'  then 1 --53
When sprom.OpisAdh = '2003707325764'  then 1 --54
When sprom.OpisAdh = '2001403653013'  then 1 --55
When sprom.OpisAdh = '2002995095021'  then 1 --56
When sprom.OpisAdh = '2007044598959'  then 1 --57
When sprom.OpisAdh = '2007876790675'  then 1 --58
When sprom.OpisAdh = '2009751461618'  then 1 --59
When sprom.OpisAdh = '2007894235318'  then 1 --60
When sprom.OpisAdh = '2006355599778'  then 1 --61
When sprom.OpisAdh = '2004789058526'  then 1 --62
When sprom.OpisAdh = '2009910479164'  then 1 --63
When sprom.OpisAdh = '2004019906924'  then 1 --64
When sprom.OpisAdh = '2009127588277'  then 1 --65
When sprom.OpisAdh = '2009197464327'  then 1 --66
When sprom.OpisAdh = '2009412130662'  then 1 --67
When sprom.OpisAdh = '2003114591455'  then 1 --68
When sprom.OpisAdh = '2005943339918'  then 1 --69
When sprom.OpisAdh = '2009933727013'  then 1 --70
When sprom.OpisAdh = '2009370233672'  then 1 --71
When sprom.OpisAdh = '2001877191530'  then 1 --72
When sprom.OpisAdh = '2002532755623'  then 1 --73
When sprom.OpisAdh = '2009420099937'  then 1 --74
When sprom.OpisAdh = '2007777604583'  then 1 --75
When sprom.OpisAdh = '2006518597337'  then 1 --76
When sprom.OpisAdh = '2005872334084'  then 1 --77
When sprom.OpisAdh = '2001167350760'  then 1 --78
When sprom.OpisAdh = '2009960624040'  then 1 --79
When sprom.OpisAdh = '2003516106677'  then 1 --80
When sprom.OpisAdh = '2006589086617'  then 1 --81
When sprom.OpisAdh = '2006562049448'  then 1 --82
When sprom.OpisAdh = '2008678479607'  then 1 --83
When sprom.OpisAdh = '2006386180075'  then 1 --84
When sprom.OpisAdh = '2006562101801'  then 1 --85
When sprom.OpisAdh = '2008653618731'  then 1 --86
When sprom.OpisAdh = '2002906046661'  then 1 --87
When sprom.OpisAdh = '2004053299471'  then 1 --88
When sprom.OpisAdh = '2008980551909'  then 1 --89
When sprom.OpisAdh = '2001137208695'  then 1 --90
When sprom.OpisAdh = '2003936352654'  then 1 --91
When sprom.OpisAdh = '2005867808460'  then 1 --92
When sprom.OpisAdh = '2004061266663'  then 1 --93
When sprom.OpisAdh = '2007111303875'  then 1 --94
When sprom.OpisAdh = '2005746705767'  then 1 --95
When sprom.OpisAdh = '2008141485814'  then 1 --96
When sprom.OpisAdh = '2003513521954'  then 1 --97
When sprom.OpisAdh = '2007670833417'  then 1 --98
When sprom.OpisAdh = '2009983975983'  then 1 --99
When sprom.OpisAdh = '2002678295762'  then 1 --101
When sprom.OpisAdh = '2002795502620'  then 1 --102
When sprom.OpisAdh = '2008304740804'  then 1 --103
When sprom.OpisAdh = '2001298510569'  then 1 --104
When sprom.OpisAdh = '2007982271846'  then 1 --105
When sprom.OpisAdh = '2001414597764'  then 1 --106
When sprom.OpisAdh = '2005486836257'  then 1 --107
When sprom.OpisAdh = '2009323623574'  then 1 --108
When sprom.OpisAdh = '2008991414422'  then 1 --109
When sprom.OpisAdh = '2005761915721'  then 1 --110
When sprom.OpisAdh = '2001686687163'  then 1 --111
When sprom.OpisAdh = '2008546829657'  then 1 --112
When sprom.OpisAdh = '2001658743507'  then 1 --113
When sprom.OpisAdh = '2004899183170'  then 1 --114
When sprom.OpisAdh = '2007496680677'  then 1 --115
When sprom.OpisAdh = '2009296400745'  then 1 --116
When sprom.OpisAdh = '2001983172119'  then 1 --117
When sprom.OpisAdh = '2001983172191'  then 1 --118
When sprom.OpisAdh = '2004487356333'  then 1 --119
When sprom.OpisAdh = '2004487356444'  then 1 --120


Else null
END ) as 'pika'
FROM sPromet
join Promet as prom on
prom.broj_ska = SPromet.broj_ska and 
prom.grp_kasa = SPromet.grp_kasa  and
prom.sifra_oe = SPromet.sifra_oe and
prom.brkasa = SPromet.brkasa

join SPrometAdh as sprom on
sprom.broj_ska = SPromet.broj_ska and 
sprom.grp_kasa = SPromet.grp_kasa  and
sprom.sifra_oe = SPromet.sifra_oe and
sprom.brkasa = SPromet.brkasa and
sprom.KlucSodrz = 'VFLOYALTY' and
sPromet.rbr = 1

join Operatori as Oper on 
Oper.Sifra_Oper = prom.Sifra_Oper and
Oper.Aktiven = 'D'

where  prom.datum_evid between @firstdate and @seconddate and Oper.Sifra_Oper = Operatori.Sifra_Oper and prom.Sifra_Oe = promet.sifra_oe
),


SkanimetUnikePerKonsumator = (SELECT 
count(distinct sprom.OpisAdh) as 'pika'


FROM sPromet
join Promet as prom on
prom.broj_ska = SPromet.broj_ska and 
prom.grp_kasa = SPromet.grp_kasa  and
prom.sifra_oe = SPromet.sifra_oe and
prom.brkasa = SPromet.brkasa

join SPrometAdh as sprom on
sprom.broj_ska = SPromet.broj_ska and 
sprom.grp_kasa = SPromet.grp_kasa  and
sprom.sifra_oe = SPromet.sifra_oe and
sprom.brkasa = SPromet.brkasa and
sprom.KlucSodrz = 'VFLOYALTY' and
sPromet.rbr = 1

join Operatori as Oper on 
Oper.Sifra_Oper = prom.Sifra_Oper and
Oper.Aktiven = 'D'

where  prom.datum_evid between @firstdate and @seconddate and Oper.Sifra_Oper = Operatori.Sifra_Oper and prom.Sifra_Oe = promet.sifra_oe
),
count(distinct Promet.sifra_oe) as 'Pika qe eshte perdor user i arkatares'

FROM sPromet
join Promet on
promet.broj_ska = SPromet.broj_ska and 
promet.grp_kasa = SPromet.grp_kasa  and
promet.sifra_oe = SPromet.sifra_oe and
promet.brkasa = SPromet.brkasa 

join Operatori on 
Operatori.Sifra_Oper = promet.Sifra_Oper and
Operatori.Aktiven = 'D'

where  promet.datum_evid between @firstdate and @seconddate 

group by operatori.Sifra_Oper, Operatori.Ime_Oper, Promet.Sifra_Oe

order by SkanimetEKartelesTePikes desc

