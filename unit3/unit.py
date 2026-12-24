
import os
import sys
import re
import subprocess

# Note - someone familiar with Windows might be able to make
# this work on Windows

if sys.platform.startswith('win') :
    print('These unit tests likely fail on Windows', os.platform)

os.system("rm testtmp/*")
os.system("mkdir -p testtmp")
os.system("rm -f cover.jpg")  # curl3.py asks before replacing it

# "python3 unit.py --offline" leaves out the samples that use the network
offline = '--offline' in sys.argv[1:]

# Known Failures
failures = [
    'count1.py',    # different on Linux and Mac
    'count2.py',    # different on Linux and Mac
    'mailcount.py',    # different on Linux and Mac
    'party3.py',    # different on Linux and Mac
    'party6.py',    # different on Linux and Mac
    'urlwords.py',    # different on Linux and Mac
    # 'urllink2.py',  -- Fixed
    # 'urllinks.py',  -- Fixed
]

toskip = [
    'notry.py', # will always exception
    'unit.py', # avoid infinite loops
    'wikigrade.py',  # talks to ctools - too complex
    'argfile.py', # argument passing - no need to test
    'argtest.py', # argument passing - no need to test
    'gitpulls.py', # No auth codes
    'urllink3.py', # might run forever
    'georeq.py',
    'geoxml.py', # its server now says to use OpenGeo
]

# Samples that --offline leaves out
network = [
    'curl1.py',
    'curl2.py',
    'curl3.py',
    'opengeo.py',
    'socket1.py',
    'socket2.py',
    'urljpeg.py',
    'urllib1.py',
    'urllib2.py',
    'urllink2.py',
    'urllinks.py',
    'urlregex.py',
    'urlwords.py',
    'xml3.py',
]

skipped = []
success = 0
fail = 0
codefolder = '../code3'

print('======== Starting Python 3 Tests ==============')


# Sorted because db2.py needs the table that db1.py creates
for i in sorted(os.listdir(codefolder)):
    if not i.endswith(".py"): 
        continue
    if i in toskip : continue
    if i.startswith('tw') : continue
    if i.startswith('txt') : continue
    base = i.replace(".py","")
    if offline and i in network :
        skipped.append(base+'.txt')
        continue
    data = open(codefolder+'/'+i).read()
    lines = data.split('\n')
    inputs = re.findall(r'input.*\([^\n]*\)',data.lower())
    finputs = re.findall(r'input.*\([^\n]*enter[^\n]*file[^\n].*\)',data.lower())
    if len(inputs) == 1 and len(finputs) == 1 : 
        cmd = "python3 "+codefolder+'/'+i+" < testinp/mbox-short.inp > testtmp/"+base+".txt"
        code = os.system(cmd)
    elif len(inputs) > 0 :
        inputname = 'testinp/'+base+'.inp'
        try:
            fh = open(inputname)
            fh.close()
            code = 0
        except:
            cmd = "Not Handled: "+i;
            code = 1

        if code == 0 :
            cmd = "python3 "+codefolder+'/'+i+" < testinp/"+base+".inp > testtmp/"+base+".txt"
            code = os.system(cmd)

    else :
        cmd = "python3 "+codefolder+'/'+i+" > testtmp/"+base+".txt"
        code = os.system(cmd)

    # For known failures, we compile and run, but ignore output
    if i in failures : 
        os.system("rm testtmp/"+base+".txt")
        # print("Removing testtmp/"+base+".txt")
        if code == 0 : continue

    if code == 0 :
        success = success + 1
        continue

    fail = fail + 1
    print ('*** FAIL3 ***',cmd)

print('Tests 3 passed:',success)
print('Tests 3 failed:',fail)
if offline : print('Skipped, need the network:',len(skipped))
if ( len(failures) > 0 ) : print('Unit Test TODO:',failures)
os.system("rm *.sqlite")
os.system("rm cover3.jpg")
os.system("rm stuff.jpg")

print("Comparing outputs...")

# code = os.system("diff -r testout testtmp | grep -v '^Only in testtmp: '")
p = os.popen("diff -r testout testtmp")
data = p.read()
lines = data.rstrip().split('\n')
diff = False
for line in lines:
    if line.startswith('Only in testtmp: ') :
        continue
    if line.startswith('Only in testout: ') and line.split(': ')[1] in skipped :
        continue
    print (line)
    diff = True
if diff or fail >= 1 :
    sys.exit(1)

