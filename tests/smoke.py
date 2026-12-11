"""Run only on a fresh test database with three accounts named after their roles."""
import os, subprocess, tempfile, secrets
from datetime import datetime
from zoneinfo import ZoneInfo
from json import dumps
from pathlib import Path
from urllib.parse import urlencode

def request(page="home", data=None, **params):
    global sid
    cmd=["php","tests/request.php",sid,urlencode(dict(p=page,**params))]
    if data is not None:
        cmd.append(dumps(data))
    r=subprocess.run(cmd,capture_output=True,text=True,check=True)
    assert not r.stderr,r.stderr
    sid=Path(os.environ["TEST_SESSION"]).read_text()
    return r.stdout

def login(role):
    global sid
    sid=secrets.token_hex(16)
    assert "Kata sandi" in request()
    assert not request(data=dict(login=role,password=os.environ["TEST_PASSWORD"]))
    assert "Assalamu" in request()

with tempfile.TemporaryDirectory() as tmp:
    os.environ["TEST_SESSION"]=tmp+"/sid"
    login("Admin")
    student=dict(nis="A001",nama="Uji <Satu>",kelas="VII",kamar="A2",wali="Anonim",kontak="000")
    assert not request("students",student)
    assert "Uji &lt;Satu&gt;" in request("students",q="A001")
    assert "ganda" in request("students",student)
    basic=dict(student_id="1",tanggal=datetime.now(ZoneInfo("Asia/Jakarta")).date().isoformat())
    assert not request("attendance",dict(**basic,kegiatan="Sekolah",status="Hadir"))
    assert not request("tahfiz",dict(**basic,surah="Al-Falaq",awal="1",akhir="5",jenis="Ziyadah",mutu="Lancar"))
    grade=dict(**basic,pelajaran="Fikih",ujian="UTS",nilai="85")
    assert not request("grades",grade)
    assert "Periksa" in request("grades",dict(grade,nilai="101"))
    assert not request("permits",dict(**basic,batas=basic["tanggal"],tujuan="Rumah",status="Di luar"))
    bill=dict(student_id="1",periode="2026-12",nominal="250000",status="Belum lunas")
    assert not request("bills",bill)
    assert "Tambah" in request("audit")
    assert "1 / 1" in request()
    assert "Model belum aktif" in request("ai",dict(task="Susun agenda rapat mingguan"))
    assert "Hadir sekolah hari ini · 1" in request("ai",dict(question="Berapa santri hadir hari ini?"))
    assert "Setoran 7 hari · 1" in request("ai",dict(question="Berapa setoran pekan ini?"))
    assert "Muat ulang" in request("students",dict(token="bad"))
    login("Bendahara")
    assert "ditolak" in request("grades")
    assert "ditolak" in request("students",student)
    assert not request("bills",dict(bill,status="Lunas"),edit=1)
    assert "Lunas" in request("bills")
    login("Pengajar")
    assert "ditolak" in request("bills")
    assert "ditolak" in request("audit")
    assert not request("grades",dict(grade,nilai="93"),edit=1)
    assert ">93<" in request("grades")
    assert not request(data=dict(logout="1"))
    assert "Kata sandi" in request()
    print("OK • login, roles, records, dashboard, AI fallback, audit, CSRF, logout")
