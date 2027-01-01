"""Local functional regression suite. Uses fresh, fictional demo sessions only."""
from urllib import request, parse, error
from http.cookiejar import CookieJar
from html import unescape
import re, sys, secrets
ROOT='http://127.0.0.1:'+str(int(sys.argv[1]) if len(sys.argv)>1 else 8081)+'/'
class Client:
    def __init__(self):
        self.cookies=CookieJar()
        self.c=request.build_opener(request.ProxyHandler({}),request.HTTPCookieProcessor(self.cookies))
        self.get('roles')
    def req(self,path,form=None,want=200):
        try:
            r=self.c.open(ROOT+path,None if form is None else parse.urlencode(form).encode(),timeout=10)
        except error.HTTPError as err:r=err
        self.html=unescape(r.read().decode())
        assert r.status==want,(path,r.status,want)
        self.path=r.geturl()[len(ROOT):]
        return self
    def get(self,page,key=0,want=200):
        return self.req('demo.php?p='+page+('&id='+str(key) if key else ''),want=want)
    def value(self,name):
        hit=re.search(r'name="'+name+r'" value="([^"]*)"',self.html)
        assert hit,('missing field',name,self.path)
        return hit.group(1)
    def post(self,op,**kv):
        return self.req(self.path,dict(csrf=self.value('csrf'),op=op,**kv))
    def has(self,*items):
        for item in items:
            assert item in self.html,('expected text',item[:40],self.path,re.findall(r'<div class="notice"[^>]*>([^<]+)',self.html)[:1])
        return self
    def lacks(self,*items):
        for item in items:assert item not in self.html,('unexpected',self.path)
        return self
    def switch(self,n):return self.post('switch',actor=n)
a,b=Client(),Client()
a.req('demo.php?p=roles',dict(op='switch',actor=1),403).get('roles')
a.req('').has('action="demo.php?p=welcome"')
a.path='demo.php?p=welcome'
a.post('tour').has('Administration')
for match in ['Class management','Teaching','Student experience','Analytics']:a.post('next').has(match)
a.post('finish').switch(1).has('Asha Rao').lacks('Class data management','Information Technology','Arjun Roy')
assert a.html.count('<optgroup label=')==4
switcher=a.html.split('<select name="actor">',1)[1].split('</select>',1)[0]
assert [part.count('<option ') for part in switcher.split('<optgroup ')[1:]]==[1,1,1,2]
def check_preview(c):
    c.get('home').has('Class data management','Preview backup','Preview deletion','Simulate confirmation')
    section=c.html.split('id="data-management"',1)[1].split('</section>',1)[0]
    assert not re.search(r'<(?:form|input|a |script|button)|onclick|href=|src=',section,re.I)
    c.post('backup_class_data').has('unavailable')
    c.post('delete_class_data').has('unavailable')
    c.get('home').has('AI Year One')
b.switch(1).has('Asha Rao')
a.post('department',name='AI practice').has('AI practice')
b.get('home').lacks('AI practice').switch(15).has('unavailable')
a.post('hod',dept=2,name='Demo Head').has('Demo Head')
a.switch(15).post('teacher',name='Demo Mentor').post('teacher',name='Subject Guide')
a.post('class',name='AI Year One',mentor=16,subject=16).has('AI Year One')
check_preview(a)
a.switch(16).has('Mentor + subject teacher','Enroll student')
check_preview(a)
a.switch(15).post('assign',mentor=16,subject=17,**{'class':2}).has('Subject Guide')
a.switch(17).has('Only the mentor').post('student',name='Fictional',**{'class':2}).has('unavailable')
c={'class':2}
a.switch(15).post('place',teacher=17,position='both',**c).has('Mentor and subject teacher assigned')
a.get('roles').has('Continue as Subject Guide')
a.switch(17).has('Mentor + subject teacher').post('student',name='First student',**c).has('First student')
a.switch(15).post('place',teacher=16,position='both',**c).has('Continue as Demo Mentor')
a.switch(16).has('Mentor + subject teacher','First student')
print('PASS smaller seed, dual role on create and reassignment, preview-only data controls')
a.switch(16).post('student',name='Demo Learner',**c).has('Demo Learner')
a.post('csv',csv='name\nSam Rai\nAlia Rao',**c).has('2 enrolled')
a.post('csv',csv='name\nBad,Row',**c).has('one fictional name')
a.get('work').post('task',name='Data report',body='Describe a table.',**c).has('Data report')
a.post('material',name='Data notes',body='One row, one example.',**c).has('Data notes')
a.get('tests').post('test',name='Demo paper',minutes=5,tries=1,**c).has('Demo paper')
a.post('publish',test=2).has('Add a question')
a.post('question',test=2,prompt='One plus two?',a='2',b='3',c='4',d='5',correct=1)
a.post('publish',test=2).has('Test published')
a.switch(19).lacks('Class data management').get('work').has('Data notes').post('handin',task=2,body='My sample submission')
a.get('reports',want=403).get('tests').has('Demo paper').lacks('One plus two?')
a.post('begin',test=2).has('One plus two?').post('submit',test=2,q0=1).has('Awaiting results').lacks('Correct answer')
a.post('submit',test=2,q0=0).has('No attempts')
a.switch(16).get('reports').has('100%','Demo Learner').post('release',test=2)
check_preview(a)
a.get('work').has('My sample submission','Data notes').post('grade',submission='2-19',grade=91,feedback='Nicely explained')
a.switch(19).get('tests').has('Score · 1 / 1').get('work').has('91 / 100','Nicely explained')
a.post('department',name='Invalid').has('unavailable')
print('PASS tour, roles, creation, mentor check, CSV, assignments, test, scoring, delayed release, analytics')
a.get('inbox').post('otp')
otp=re.search(r'Your code · <b>([0-9]+)',a.html).group(1)
a.post('verify',code=otp).has('Code verified').post('verify',code=otp).has('expired')
a.post('otp').has('Wait 30')
a.switch(16).get('inbox').post('reset_link')
link=a.value('link')
a.post('open_link',link=link)
grant=a.value('grant')
pw=secrets.token_hex(9)
a.post('set_password',practice=pw,grant=grant).has('updated for this fictional account')
a.post('open_link',link=link).has('invalid or expired')
a.post('check_password',practice=pw).has('matched')
b.post('department',name='Other demo').get('home').has('Other demo')
a.post('reset').switch(1).lacks('AI practice','Other demo')
b.get('home').has('Other demo')
a.switch(13).get('tests').post('begin',test=1).post('submit',test=1,q0=1,q1=2,q2=0).has('Score · 3 / 3')
a.get('tests').post('begin',test=1).post('submit',test=1,q0=0,q1=0,q2=0).has('Score · 1 / 3')
a.get('inbox').post('otp')
actual=re.search(r'Your code · <b>([0-9]+)',a.html).group(1)
wrong='000000' if actual!='000000' else '111111'
for i in [2,1,0]:a.post('verify',code=wrong).has(str(i)+' attempts left')
a.post('verify',code=actual).has('expired')
a.post('exit').has('Explore Demo')
b.switch(1).has('Faculty Management','assets/roles/admin.css','Switch role')
b.post('faculty_csv',csv='faculty,email\nFiction,invalid').has('example.org email address')
b.post('faculty_csv',csv='faculty,email,bos,chairman\nScience,dept@example.org,Robotics,Demo Chair').has('Robotics','Demo Chair')
b.switch(2).has('assets/roles/hod.css','Teacher Management','Class Management')
b.post('teachers_csv',csv='name\nSample Instructor').has('Sample Instructor')
b.post('classes_csv',mentor=5,csv='name,academic,year,type,section,room,capacity\nSample Class,2026-2027,1,UG,A,102,30').has('Sample Class','102')
b.switch(5).has('assets/roles/teacher.css','class-footer','Sample Class')
b.post('teachers_csv',csv='name\nUnauthorized').has('unavailable').lacks('Unauthorized')
b.switch(13).has('assets/roles/student.css','classmates-grid','notification-grid')
b.post('faculty_csv',csv='faculty,email\nInvalid,dept@example.org').has('unavailable')
b.post('exit').has('Explore Demo')
print('PASS four dashboard templates, sample CSV imports and role permissions')
print('PASS CSRF, OTP, cooldown, single-use reset, separation, reset and exit')
