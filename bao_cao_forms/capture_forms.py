import subprocess
import os
import shutil

chrome_path = r"C:\Program Files\Google\Chrome\Application\chrome.exe"
if not os.path.exists(chrome_path):
    chrome_path = r"C:\Program Files (x86)\Microsoft\Edge\Application\msedge.exe"

current_dir = os.path.dirname(os.path.abspath(__file__))
artifact_dir = r"C:\Users\Dell\.gemini\antigravity\brain\a6ae5239-c1e4-44d1-8d53-ea4ccb0a03a2"

tasks = [
    {
        "html": os.path.join(current_dir, "phieu_dang_ky_hoc_vien_bw.html"),
        "png": os.path.join(current_dir, "hinh1_bieu_mau_dang_ky_hoc_vien.png"),
        "artifact_png": os.path.join(artifact_dir, "hinh1_bieu_mau_dang_ky_hoc_vien.png"),
        "width": 900,
        "height": 1260,
    },
    {
        "html": os.path.join(current_dir, "phieu_khao_sat_dau_vao_bw.html"),
        "png": os.path.join(current_dir, "hinh2_bieu_mau_khao_sat_dau_vao.png"),
        "artifact_png": os.path.join(artifact_dir, "hinh2_bieu_mau_khao_sat_dau_vao.png"),
        "width": 900,
        "height": 1280,
    }
]

for task in tasks:
    html_url = "file:///" + task["html"].replace("\\", "/")
    out_png = task["png"]
    
    cmd = [
        chrome_path,
        "--headless=new",
        "--disable-gpu",
        "--hide-scrollbars",
        "--force-device-scale-factor=2",
        f"--window-size={task['width']},{task['height']}",
        f"--screenshot={out_png}",
        html_url
    ]
    
    print(f"Executing: {' '.join(cmd)}")
    result = subprocess.run(cmd, capture_output=True, text=True)
    if os.path.exists(out_png):
        file_size = os.path.getsize(out_png)
        print(f"Successfully generated: {out_png} ({file_size} bytes)")
        os.makedirs(artifact_dir, exist_ok=True)
        shutil.copy2(out_png, task["artifact_png"])
        print(f"Copied to artifact dir: {task['artifact_png']}")
    else:
        print(f"Failed to generate {out_png}. Stderr: {result.stderr}")
