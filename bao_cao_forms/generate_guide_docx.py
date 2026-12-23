import os
from docx import Document
from docx.shared import Inches, Pt, Cm, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_ALIGN_VERTICAL
from docx.oxml import OxmlElement, parse_xml
from docx.oxml.ns import qn, nsdecls


def set_cell_background(cell, fill_hex):
    tcPr = cell._tc.get_or_add_tcPr()
    shd = parse_xml(f'<w:shd {nsdecls("w")} w:fill="{fill_hex}"/>')
    tcPr.append(shd)


def set_cell_margins(cell, top=100, bottom=100, left=140, right=140):
    tcPr = cell._tc.get_or_add_tcPr()
    tcMar = OxmlElement('w:tcMar')
    for m, val in [('top', top), ('bottom', bottom), ('left', left), ('right', right)]:
        node = OxmlElement(f'w:{m}')
        node.set(qn('w:w'), str(val))
        node.set(qn('w:type'), 'dxa')
        tcMar.append(node)
    tcPr.append(tcMar)


def set_table_borders(table, color="CBD5E1"):
    tblPr = table._tbl.tblPr
    borders = parse_xml(f'''
        <w:tblBorders {nsdecls("w")}>
            <w:top w:val="single" w:sz="6" w:space="0" w:color="{color}"/>
            <w:bottom w:val="single" w:sz="6" w:space="0" w:color="{color}"/>
            <w:left w:val="single" w:sz="6" w:space="0" w:color="{color}"/>
            <w:right w:val="single" w:sz="6" w:space="0" w:color="{color}"/>
            <w:insideH w:val="single" w:sz="4" w:space="0" w:color="{color}"/>
            <w:insideV w:val="single" w:sz="4" w:space="0" w:color="{color}"/>
        </w:tblBorders>
    ''')
    tblPr.append(borders)


def add_callout_box(doc, title_text, body_text, border_color="2563EB", bg_color="F1F5F9"):
    tbl = doc.add_table(rows=1, cols=1)
    tbl.alignment = WD_TABLE_ALIGNMENT.CENTER
    cell = tbl.cell(0, 0)
    cell.width = Cm(16)
    set_cell_background(cell, bg_color)
    set_cell_margins(cell, top=120, bottom=120, left=180, right=160)

    tcPr = cell._tc.get_or_add_tcPr()
    borders = parse_xml(f'''
        <w:tcBorders {nsdecls("w")}>
            <w:top w:val="none" w:sz="0" w:space="0" w:color="auto"/>
            <w:left w:val="single" w:sz="24" w:space="0" w:color="{border_color}"/>
            <w:bottom w:val="none" w:sz="0" w:space="0" w:color="auto"/>
            <w:right w:val="none" w:sz="0" w:space="0" w:color="auto"/>
        </w:tcBorders>
    ''')
    tcPr.append(borders)

    p = cell.paragraphs[0]
    p.paragraph_format.space_before = Pt(0)
    p.paragraph_format.space_after = Pt(4)
    p.paragraph_format.line_spacing = 1.25
    r_title = p.add_run(title_text)
    r_title.bold = True
    r_title.font.name = "Times New Roman"
    r_title.font.size = Pt(12)
    r_title.font.color.rgb = RGBColor(0x1E, 0x3A, 0x8A)

    p2 = cell.add_paragraph()
    p2.paragraph_format.space_before = Pt(0)
    p2.paragraph_format.space_after = Pt(0)
    p2.paragraph_format.line_spacing = 1.3
    p2.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    r_body = p2.add_run(body_text)
    r_body.italic = True
    r_body.font.name = "Times New Roman"
    r_body.font.size = Pt(12.5)
    r_body.font.color.rgb = RGBColor(0x1E, 0x29, 0x3B)

    spacer = doc.add_paragraph()
    spacer.paragraph_format.space_before = Pt(0)
    spacer.paragraph_format.space_after = Pt(6)


def add_heading_1(doc, text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(14)
    p.paragraph_format.space_after = Pt(6)
    p.paragraph_format.keep_with_next = True
    r = p.add_run(text)
    r.bold = True
    r.font.name = "Times New Roman"
    r.font.size = Pt(14)
    r.font.color.rgb = RGBColor(0x0F, 0x17, 0x2A)
    return p


def add_heading_2(doc, text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(10)
    p.paragraph_format.space_after = Pt(4)
    p.paragraph_format.keep_with_next = True
    r = p.add_run(text)
    r.bold = True
    r.font.name = "Times New Roman"
    r.font.size = Pt(13)
    r.font.color.rgb = RGBColor(0x1E, 0x40, 0xAF)
    return p


def add_heading_3(doc, text):
    p = doc.add_paragraph()
    p.paragraph_format.space_before = Pt(8)
    p.paragraph_format.space_after = Pt(3)
    p.paragraph_format.keep_with_next = True
    r = p.add_run(text)
    r.bold = True
    r.font.name = "Times New Roman"
    r.font.size = Pt(12.5)
    r.font.color.rgb = RGBColor(0x1E, 0x29, 0x3B)
    return p


def add_body_p(doc, text, bold_prefix=None, space_after=5):
    p = doc.add_paragraph()
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    p.paragraph_format.space_before = Pt(0)
    p.paragraph_format.space_after = Pt(space_after)
    p.paragraph_format.line_spacing = 1.3
    if bold_prefix:
        rb = p.add_run(bold_prefix)
        rb.bold = True
        rb.font.name = "Times New Roman"
        rb.font.size = Pt(13)
    r = p.add_run(text)
    r.font.name = "Times New Roman"
    r.font.size = Pt(13)
    return p


def add_bullet(doc, bold_prefix, text, level=0):
    p = doc.add_paragraph(style='List Bullet')
    p.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    p.paragraph_format.space_before = Pt(0)
    p.paragraph_format.space_after = Pt(3)
    p.paragraph_format.line_spacing = 1.25
    if level > 0:
        p.paragraph_format.left_indent = Cm(1.25 * (level + 1))
    if bold_prefix:
        rb = p.add_run(bold_prefix)
        rb.bold = True
        rb.font.name = "Times New Roman"
        rb.font.size = Pt(12.5)
    r = p.add_run(text)
    r.font.name = "Times New Roman"
    r.font.size = Pt(12.5)
    return p


def build_document():
    doc = Document()

    # Set default font
    normal_style = doc.styles['Normal']
    normal_style.font.name = 'Times New Roman'
    normal_style.font.size = Pt(13)
    normal_style._element.rPr.rFonts.set(qn('w:eastAsia'), 'Times New Roman')

    # Page setup: A4, Vietnamese academic margins
    for section in doc.sections:
        section.page_width = Cm(21.0)
        section.page_height = Cm(29.7)
        section.top_margin = Cm(2.0)
        section.bottom_margin = Cm(2.0)
        section.left_margin = Cm(3.0)
        section.right_margin = Cm(2.0)

    # Document Title
    title_p = doc.add_paragraph()
    title_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    title_p.paragraph_format.space_before = Pt(0)
    title_p.paragraph_format.space_after = Pt(4)
    rt = title_p.add_run("HƯỚNG DẪN XÂY DỰNG MÔ HÌNH USE CASE, ACTIVITY VÀ SEQUENCE")
    rt.bold = True
    rt.font.name = "Times New Roman"
    rt.font.size = Pt(16)
    rt.font.color.rgb = RGBColor(0x0F, 0x17, 0x2A)

    sub_p = doc.add_paragraph()
    sub_p.alignment = WD_ALIGN_PARAGRAPH.CENTER
    sub_p.paragraph_format.space_before = Pt(0)
    sub_p.paragraph_format.space_after = Pt(14)
    rs = sub_p.add_run("(Áp dụng chuẩn cấu trúc báo cáo mẫu cho Hệ thống Học tập trực tuyến & Cá nhân hóa lộ trình 4 kỹ năng)")
    rs.italic = True
    rs.font.name = "Times New Roman"
    rs.font.size = Pt(12.5)
    rs.font.color.rgb = RGBColor(0x47, 0x55, 0x69)

    # =========================================================
    # PHẦN 1: CÔNG THỨC TRÌNH BÀY & LẬP LUẬN TỪ BÁO CÁO MẪU
    # =========================================================
    add_heading_1(doc, "PHẦN 1: PHÂN TÍCH CÔNG THỨC TRÌNH BÀY & LẬP LUẬN TỪ BÀI MẪU")
    add_body_p(
        doc,
        "Qua phân tích Chương 4 của báo cáo mẫu (Hệ thống Quản lý Phòng Gym), cách trình bày và lập luận đạt chuẩn học thuật cao nhờ tuân thủ chặt chẽ phương pháp phân rã từ trên xuống (Top-Down) và tính đồng bộ 1-1 giữa các loại sơ đồ UML:"
    )

    add_heading_2(doc, "1.1. Quy tắc \"Tổng thể gọn – Chi tiết mới tách\"")
    add_bullet(
        doc,
        "Ở Sơ đồ Use Case tổng thể (Mức 0): ",
        "Tuyệt đối không nhồi nhét hàng chục hình elip chi tiết vào chung một khung hình. Chỉ gom hệ thống thành 7–9 cụm chức năng lớn (tương ứng trực tiếp với các nhánh trong sơ đồ phân rã chức năng BFD ở mục 4.1) và kết nối với các tác nhân (Actors)."
    )
    add_bullet(
        doc,
        "Khi đi vào từng mục con (4.2.1, 4.2.2...): ",
        "Mới tiến hành phân rã từng cụm chức năng thành Use Case cấp 1, chọn 1 nghiệp vụ cốt lõi để phân rã thành Use Case cấp 2, rồi vẽ Activity và Sequence cho đúng nghiệp vụ cấp 2 đó."
    )

    add_heading_2(doc, "1.2. Công thức \"Bộ 4 đồng bộ\" cho mỗi phân hệ 4.2.x")
    add_body_p(doc, "Mỗi mục 4.2.x trong báo cáo mẫu luôn tuân theo đúng 5 thành phần liên hoàn sau:")
    add_bullet(
        doc,
        "Thành phần 1 – Đoạn văn lập luận mở đầu (6–8 dòng): ",
        "2–3 câu đầu tóm tắt vai trò các Actor và các chức năng tổng quan trong Use Case cấp 1. Các câu tiếp theo dùng cụm chuyển ý \"Đi sâu vào nghiệp vụ [Tên nghiệp vụ trọng tâm]...\" để thuật lại mạch xử lý: Tác nhân gửi yêu cầu -> Hệ thống kiểm tra điều kiện -> Rẽ nhánh hợp lệ/lỗi -> Lưu CSDL -> Thông báo kết quả."
    )
    add_bullet(
        doc,
        "Thành phần 2 – Sơ đồ phân rã Use Case cấp 1 (uc <Tên phân hệ>): ",
        "Đặt tên phân hệ làm Use Case trung tâm, nối ra 4–6 chức năng con bằng quan hệ <<include>> hoặc <<extend>>."
    )
    add_bullet(
        doc,
        "Thành phần 3 – Sơ đồ phân rã Use Case cấp 2 (uc <Tên nghiệp vụ trọng tâm>): ",
        "Chọn 1 nghiệp vụ tiêu biểu nhất từ cấp 1 để phân tách chi tiết từng bước tương tác và các trường hợp ngoại lệ/báo lỗi."
    )
    add_bullet(
        doc,
        "Thành phần 4 – Sơ đồ Activity (Activity <Tên nghiệp vụ trọng tâm>): ",
        "Chia Swimlane rõ ràng (bên Người dùng | bên Hệ thống). Có nút Start (chấm đen), hình thoi kiểm tra điều kiện, thanh ngang Fork/Join (khi xử lý song song) và kết thúc (End)."
    )
    add_bullet(
        doc,
        "Thành phần 5 – Sơ đồ Sequence (sd <Tên nghiệp vụ trọng tâm>): ",
        "Sử dụng 4 cột Lifeline chuẩn theo mẫu: Lifeline1: <Actor>, Giao diện, Xử lý, CSDL. Đánh số thông điệp 1, 2, 3... khớp hoàn toàn với luồng trên Activity Diagram, kết hợp các khung loop (lặp nhập lại), alt (rẽ nhánh điều kiện) và par (xử lý song song)."
    )

    # =========================================================
    # PHẦN 2: ÁP DỤNG VÀO HỆ THỐNG CỦA BẠN
    # =========================================================
    add_heading_1(doc, "PHẦN 2: CẤU TRÚC MỤC 4.2 CHO HỆ THỐNG CỦA BẠN")

    add_heading_2(doc, "2.1. Sơ đồ Use Case tổng thể hệ thống (Mức 0)")
    add_body_p(
        doc,
        "Bám sát 100% mã nguồn và cơ sở dữ liệu thực tế của website (không thêm chức năng ảo), sơ đồ Use Case tổng thể gồm 3 Tác nhân (Actor) và 7 Cụm Use Case lớn:"
    )
    add_bullet(doc, "Tác nhân (Actors): ", "Quản trị viên (Admin), Giảng viên, Học viên.")
    add_bullet(doc, "Cụm 1 – Quản lý tài khoản & Xác thực: ", "Kết nối với Quản trị viên, Giảng viên, Học viên.")
    add_bullet(doc, "Cụm 2 – Quản trị giảng viên & Phân công: ", "Kết nối với Quản trị viên.")
    add_bullet(doc, "Cụm 3 – Quản lý môn học & Cấp độ: ", "Kết nối với Quản trị viên (tạo/sửa môn, thiết lập cấp độ) và Giảng viên (xem môn phụ trách).")
    add_bullet(doc, "Cụm 4 – Khảo sát & Đánh giá đầu vào: ", "Kết nối với Học viên (khảo sát, làm test đầu vào) và Giảng viên (soạn câu hỏi đầu vào).")
    add_bullet(doc, "Cụm 5 – Lộ trình học tập & Thi cấp độ: ", "Kết nối với Học viên (xem lộ trình, học 4 kỹ năng, thi mở khóa cấp độ).")
    add_bullet(doc, "Cụm 6 – Quản lý bài giảng & Ngân hàng đề thi: ", "Kết nối với Giảng viên (soạn bài học, câu hỏi, cấu hình đề thi) và Học viên (làm bài kiểm tra).")
    add_bullet(doc, "Cụm 7 – Báo cáo năng lực & Luyện lại câu sai: ", "Kết nối với Học viên (biểu đồ Radar, làm lại câu sai), Giảng viên và Quản trị viên (Dashboard thống kê điểm yếu & Top 10 câu sai).")

    add_heading_2(doc, "2.2. Bảng phân chia 6 phân hệ chi tiết (Mục 4.2.1 đến 4.2.6)")
    table = doc.add_table(rows=7, cols=3)
    table.alignment = WD_TABLE_ALIGNMENT.CENTER
    set_table_borders(table)

    headers = ["Mục", "Tên phân hệ (Use Case Cấp 1)", "Nghiệp vụ trọng tâm vẽ Use Case Cấp 2 + Activity + Sequence"]
    col_widths = [Cm(1.8), Cm(6.5), Cm(7.7)]
    hdr_cells = table.rows[0].cells
    for i, text in enumerate(headers):
        hdr_cells[i].width = col_widths[i]
        set_cell_background(hdr_cells[i], "1E3A8A")
        set_cell_margins(hdr_cells[i], top=100, bottom=100, left=120, right=120)
        p = hdr_cells[i].paragraphs[0]
        p.alignment = WD_ALIGN_PARAGRAPH.CENTER
        r = p.add_run(text)
        r.bold = True
        r.font.name = "Times New Roman"
        r.font.size = Pt(12)
        r.font.color.rgb = RGBColor(0xFF, 0xFF, 0xFF)

    rows_data = [
        ("4.2.1", "Tài khoản & Xác thực", "Đăng ký tài khoản học viên"),
        ("4.2.2", "Quản trị giảng viên & Môn học (Admin)", "Cấp tài khoản & Phân công giảng viên"),
        ("4.2.3", "Khảo sát & Đánh giá đầu vào", "Làm bài kiểm tra đầu vào (Placement Test)"),
        ("4.2.4", "Lộ trình học tập & Kiểm tra cấp độ", "Thi tổng kết & Mở khóa cấp độ tiếp theo"),
        ("4.2.5", "Quản lý bài giảng & Ngân hàng câu hỏi", "Tạo câu hỏi 4 kỹ năng vào đề thi"),
        ("4.2.6", "Báo cáo năng lực & Luyện lại câu sai", "Làm lại câu hỏi sai (Redo Mistakes)"),
    ]

    for idx, row_vals in enumerate(rows_data, start=1):
        row_cells = table.rows[idx].cells
        bg = "FFFFFF" if idx % 2 == 1 else "F8FAFC"
        for i, val in enumerate(row_vals):
            row_cells[i].width = col_widths[i]
            set_cell_background(row_cells[i], bg)
            set_cell_margins(row_cells[i], top=80, bottom=80, left=120, right=120)
            p = row_cells[i].paragraphs[0]
            if i == 0:
                p.alignment = WD_ALIGN_PARAGRAPH.CENTER
            r = p.add_run(val)
            if i == 0 or i == 2:
                r.bold = True
            r.font.name = "Times New Roman"
            r.font.size = Pt(12)

    spacer = doc.add_paragraph()
    spacer.paragraph_format.space_after = Pt(4)

    # =========================================================
    # PHẦN 3: CHI TIẾT TỪNG PHÂN HỆ 4.2.1 -> 4.2.6
    # =========================================================
    add_heading_1(doc, "PHẦN 3: HƯỚNG DẪN CHI TIẾT LẬP LUẬN & KỊCH BẢN VẼ TỪNG MỤC")

    # ---------------------------------------------------------
    # 4.2.1
    # ---------------------------------------------------------
    add_heading_2(doc, "4.2.1. Tài khoản & Xác thực")
    add_callout_box(
        doc,
        "Đoạn văn lập luận mẫu (Copy đưa vào báo cáo Word):",
        "Mục này đặc tả luồng tương tác cơ bản của các tác nhân (Quản trị viên, Giảng viên, Học viên) khi truy cập và quản lý phiên làm việc trên hệ thống. Ở mức tổng quát, phân hệ bao gồm các chức năng đăng ký tài khoản miễn phí dành cho học viên, đăng nhập phân luồng theo vai trò, kiểm tra trạng thái hoạt động tài khoản và đăng xuất. Đi sâu vào nghiệp vụ Đăng ký tài khoản học viên, luồng hoạt động (Activity) và biểu đồ tuần tự (Sequence) thể hiện quá trình kiểm tra tính hợp lệ của dữ liệu đầu vào: khi người học gửi biểu mẫu thông tin cá nhân, hệ thống sẽ tự động kiểm tra các trường bắt buộc, độ dài mật khẩu tối thiểu 6 ký tự và đối chiếu địa chỉ email trong cơ sở dữ liệu để tránh trùng lặp. Nếu thỏa mãn điều kiện, hệ thống tiến hành băm mật khẩu bằng thuật toán bảo mật, khởi tạo đồng thời bản ghi người dùng và hồ sơ học viên, thiết lập phiên đăng nhập (Session) và điều hướng sang bước khảo sát mục tiêu học tập."
    )
    add_bullet(doc, "Sơ đồ Use Case cấp 1 (uc Tài khoản & Xác thực): ", "Trung tâm là Quản lý tài khoản & Xác thực nối với 3 Actor. Bao gồm các Use Case con: Đăng ký học viên (chỉ nối Học viên), Đăng nhập, Kiểm tra trạng thái tài khoản, Đăng xuất.")
    add_bullet(doc, "Sơ đồ Use Case cấp 2 (uc Đăng ký tài khoản học viên): ", "Actor Học viên. Use Case gốc Đăng ký tài khoản học viên --<<include>>--> Nhập thông tin cá nhân (Họ tên, Email, SĐT, Ngày sinh, Mật khẩu), Kiểm tra hợp lệ & Trùng lặp Email, Mã hóa mật khẩu & Lưu tài khoản, Chuyển hướng sang Khảo sát. Nhánh lỗi: Thông báo lỗi dữ liệu / Email đã tồn tại --<<extend>>--> Kiểm tra hợp lệ & Trùng lặp Email.")
    add_bullet(doc, "Sơ đồ Activity (Activity Đăng ký tài khoản học viên): ", "2 Swimlane (Học viên | Hệ thống). Bắt đầu -> Học viên chọn Đăng ký -> Hệ thống hiển thị form -> Học viên nhập thông tin & gửi -> Hệ thống kiểm tra trường bắt buộc, mật khẩu >= 6 ký tự & email trùng -> [Không hợp lệ] Thông báo lỗi và quay lại nhập lại | [Hợp lệ] -> Thanh Fork song song: (Mã hóa mật khẩu & Lưu bảng nguoi_dung // Khởi tạo hồ sơ bảng hoc_vien) -> Thanh Join -> Tạo Session & Điều hướng sang trang Khảo sát -> Học viên nhận giao diện Khảo sát -> Kết thúc.")
    add_bullet(doc, "Sơ đồ Sequence (sd Đăng ký tài khoản học viên): ", "4 Lifelines: Lifeline1: Học viên, Giao diện, Xử lý, CSDL.")
    add_bullet(doc, "Luồng thông điệp: ", "1: Chọn đăng ký -> 2: Hiển thị form -> Khung loop [Nhập thông tin hợp lệ]: (3: Nhập thông tin & bấm Đăng ký -> 4: Gửi yêu cầu kiểm tra -> 5: Truy vấn kiểm tra email tồn tại trên CSDL -> 6: Trả kết quả) -> Khung alt [Dữ liệu lỗi hoặc Email đã tồn tại]: (7: Trả thông báo lỗi -> 8: Hiển thị lỗi cho Học viên) / [Dữ liệu hợp lệ]: (9: Mã hóa mật khẩu (self-call trên Xử lý) -> Khung par [Lưu tài khoản]: 10: Lưu bảng nguoi_dung & 11: Lưu bảng hoc_vien -> 12: Trả trạng thái thành công -> 13: Tạo Session & Chuyển hướng trang Khảo sát -> 14: Hiển thị màn hình Khảo sát cho Học viên).", level=1)

    # ---------------------------------------------------------
    # 4.2.2
    # ---------------------------------------------------------
    add_heading_2(doc, "4.2.2. Quản trị giảng viên & Môn học (Admin)")
    add_callout_box(
        doc,
        "Đoạn văn lập luận mẫu (Copy đưa vào báo cáo Word):",
        "Mục này mô tả quyền hạn quản trị cao nhất của Quản trị viên nhằm đảm bảo tính kiểm soát chất lượng đào tạo và cấu trúc chương trình học của hệ thống. Khác với học viên tự do đăng ký, hệ thống đóng hoàn toàn quyền đăng ký công khai đối với vai trò giảng viên; mọi thao tác cấp phát tài khoản giảng dạy, chỉnh sửa thông tin, tạm khóa/mở khóa tài khoản, cũng như tạo mới môn học và thiết lập cấp độ đào tạo đều do Quản trị viên thực hiện. Đi sâu vào nghiệp vụ Cấp tài khoản & Phân công giảng viên, khi Quản trị viên nhập hồ sơ giảng viên mới và chọn bộ môn phụ trách (hoặc tự nhập tên môn học mới để mở rộng chương trình), hệ thống sẽ kiểm tra email trùng lặp, tự động tìm hoặc khởi tạo môn học mới nếu chưa tồn tại, sau đó lưu đồng bộ tài khoản người dùng, hồ sơ giảng viên và bảng phân công giảng dạy vào cơ sở dữ liệu."
    )
    add_bullet(doc, "Sơ đồ Use Case cấp 1 (uc Quản trị giảng viên & Môn học): ", "Actor Quản trị viên. Các Use Case con: Cấp tài khoản giảng viên, Cập nhật / Khóa tài khoản giảng viên, Quản lý danh mục môn học, Thiết lập cấp độ đào tạo, Xem thống kê tổng quan hệ thống.")
    add_bullet(doc, "Sơ đồ Use Case cấp 2 (uc Cấp tài khoản & Phân công giảng viên): ", "Actor Quản trị viên. Bao gồm (<<include>>): Nhập thông tin giảng viên, Chọn/Tạo môn học phụ trách, Kiểm tra trùng lặp Email, Lưu tài khoản & Phân công giảng dạy. Nhánh mở rộng (<<extend>>): Thông báo email đã tồn tại.")
    add_bullet(doc, "Sơ đồ Activity (Activity Cấp tài khoản & Phân công giảng viên): ", "2 Swimlane (Quản trị viên | Hệ thống). Quản trị viên chọn Tạo giảng viên -> Hệ thống hiển thị form & danh sách môn học -> Quản trị viên nhập thông tin & chọn/gõ môn mới -> Hệ thống kiểm tra email trùng -> [Trùng email] Báo lỗi quay lại form | [Hợp lệ] -> Kiểm tra môn học tự nhập -> [Có môn mới] Tự động tạo bản ghi trong bảng mon_hoc -> Thanh Fork: (Lưu nguoi_dung // Lưu giang_vien // Lưu phan_cong_giang_day) -> Thanh Join -> Thông báo cấp tài khoản thành công -> Kết thúc.")
    add_bullet(doc, "Sơ đồ Sequence (sd Cấp tài khoản & Phân công giảng viên): ", "4 Lifelines: Lifeline1: Quản trị viên, Giao diện, Xử lý, CSDL. Sử dụng loop nhập thông tin, alt kiểm tra email trùng, opt/alt tạo môn học mới nếu Admin nhập custom_subject, và par lưu đồng thời 3 bảng nguoi_dung, giang_vien, phan_cong_giang_day rồi trả thông báo thành công về Giao diện.")

    # ---------------------------------------------------------
    # 4.2.3
    # ---------------------------------------------------------
    add_heading_2(doc, "4.2.3. Khảo sát & Đánh giá đầu vào")
    add_callout_box(
        doc,
        "Đoạn văn lập luận mẫu (Copy đưa vào báo cáo Word):",
        "Mục này đặc tả luồng tương tác cá nhân hóa điểm xuất phát cho Học viên ngay sau khi gia nhập hệ thống thông qua bảng khảo sát nhu cầu và bài kiểm tra năng lực đầu vào (Placement Test). Ở cấp độ tổng quát, học viên lựa chọn môn học muốn theo đuổi, xác định mục tiêu học tập, định lượng thời gian tự học mỗi ngày, sau đó tiến hành làm bài thi đầu vào hoặc truy cập lộ trình cơ bản. Đi sâu vào nghiệp vụ Làm bài kiểm tra đầu vào, khi học viên nộp bài (hoặc hết thời gian đếm ngược), hệ thống tiếp nhận các câu trả lời theo nhiều định dạng (trắc nghiệm, thu âm giọng nói, sắp xếp từ, dịch câu), tự động chuẩn hóa chuỗi và đối chiếu đáp án để chấm điểm. Dựa trên tỷ lệ phần trăm điểm đạt được, hệ thống lưu kết quả chi tiết vào cơ sở dữ liệu, đồng thời tự động mở khóa cấp độ đầu tiên (hoặc mở khóa vượt cấp lên cấp độ kế tiếp nếu đạt từ 75% trở lên) và hiển thị bảng kết quả chi tiết cho học viên."
    )
    add_bullet(doc, "Sơ đồ Use Case cấp 1 (uc Khảo sát & Đánh giá đầu vào): ", "Actors: Học viên, Giảng viên. Học viên nối với: Khảo sát mục tiêu & thời gian học, Làm bài kiểm tra đầu vào, Xem kết quả & Xếp cấp độ. Giảng viên nối với: Thiết lập câu hỏi bài thi đầu vào.")
    add_bullet(doc, "Sơ đồ Use Case cấp 2 (uc Làm bài kiểm tra đầu vào): ", "Actor Học viên. Bao gồm (<<include>>): Tải đề thi & Chạy đồng hồ đếm ngược, Trả lời câu hỏi 4 kỹ năng, Nộp bài kiểm tra, Chấm điểm tự động & Lưu chi tiết bài làm, Mở khóa cấp độ xuất phát & Hiển thị kết quả.")
    add_bullet(doc, "Sơ đồ Activity (Activity Làm bài kiểm tra đầu vào): ", "2 Swimlane (Học viên | Hệ thống). Học viên chọn Làm test đầu vào -> Hệ thống tải danh sách câu hỏi & bật bộ đếm thời gian -> Học viên lần lượt trả lời câu hỏi -> Kiểm tra điều kiện [Hết giờ hoặc Bấm Nộp bài] -> Hệ thống chấm tự động từng loại câu hỏi -> Thanh Fork: (Lưu ket_qua_bai_kiem_tra // Lưu chi_tiet_bai_lam) -> Thanh Join -> Kiểm tra điểm phần trăm: [>= 75%] Mở khóa cấp độ 1 và cấp độ 2 | [< 75%] Mở khóa cấp độ 1 -> Hiển thị trang kết quả chi tiết cho Học viên -> Kết thúc.")
    add_bullet(doc, "Sơ đồ Sequence (sd Làm bài kiểm tra đầu vào): ", "4 Lifelines: Lifeline1: Học viên, Giao diện, Xử lý, CSDL. 1: Yêu cầu làm test đầu vào -> 2-4: Lấy câu hỏi từ CSDL & hiển thị kèm timer -> loop [Làm bài]: Học viên điền đáp án -> 5-6: Nộp bài (submitExam) -> 7: Tự gọi chamDiemVaChuanHoa() -> par lưu ket_qua_bai_kiem_tra và chi_tiet_bai_lam -> alt [Đạt >= 75%]: Mở khóa cấp độ 1 & 2 / [Dưới 75%]: Mở khóa cấp độ 1 -> Trả kết quả và hiển thị trang Exam Result cho Học viên.")

    # ---------------------------------------------------------
    # 4.2.4
    # ---------------------------------------------------------
    add_heading_2(doc, "4.2.4. Lộ trình học tập & Kiểm tra cấp độ")
    add_callout_box(
        doc,
        "Đoạn văn lập luận mẫu (Copy đưa vào báo cáo Word):",
        "Mục này mô tả cơ chế học tập lũy tiến theo chu trình sư phạm chuẩn hóa (Nghe – Nói – Đọc – Viết) nhằm đảm bảo học viên nắm chắc kiến thức nền tảng trước khi lên trình độ cao hơn. Ở mức tổng quát, học viên xem sơ đồ lộ trình theo cấp độ, chuyển đổi môn học đang theo đuổi, tương tác với bài giảng 4 kỹ năng (nghe audio, thu âm chấm phát âm qua Web Speech API, ghép từ và dịch câu), đánh dấu hoàn thành bài học và làm bài thi tổng kết cấp độ. Đi sâu vào nghiệp vụ Thi tổng kết & Mở khóa cấp độ tiếp theo, sau khi học viên nộp bài thi cấp độ, hệ thống tự động chấm điểm và đối chiếu kết quả với ngưỡng điểm đạt chuẩn (passing score). Nếu đạt từ ngưỡng quy định trở lên, hệ thống ghi nhận hoàn thành cấp độ hiện tại, tự động mở khóa cấp độ kế tiếp trong bảng tiến độ cấp độ và thông báo kết quả chúc mừng cho người học."
    )
    add_bullet(doc, "Sơ đồ Use Case cấp 1 (uc Lộ trình học tập & Kiểm tra cấp độ): ", "Actor Học viên. Use Case con: Xem lộ trình học theo cấp độ, Chuyển đổi môn học, Học bài giảng 4 kỹ năng, Đánh dấu hoàn thành bài học, Làm bài thi tổng kết cấp độ.")
    add_bullet(doc, "Sơ đồ Use Case cấp 2 (uc Thi tổng kết & Mở khóa cấp độ tiếp theo): ", "Actor Học viên. Bao gồm (<<include>>): Làm bài thi tổng kết cấp độ, Chấm điểm & Lưu kết quả, Đối chiếu ngưỡng điểm đạt. Mở rộng (<<extend>>): Mở khóa cấp độ tiếp theo (khi đạt điểm sàn) và Thông báo chưa đạt & Giữ trạng thái khóa (khi dưới điểm sàn).")
    add_bullet(doc, "Sơ đồ Activity (Activity Thi tổng kết & Mở khóa cấp độ tiếp theo): ", "2 Swimlane (Học viên | Hệ thống). Học viên hoàn tất và nộp bài thi cấp độ -> Hệ thống chấm điểm & Lưu kết quả bài thi -> Kiểm tra điều kiện [Điểm đạt >= Ngưỡng điểm đạt?] -> [Không đạt] Giữ nguyên trạng thái khóa cấp độ tiếp theo & Hiển thị thông báo chưa đạt về cho Học viên | [Đạt] Kiểm tra [Còn cấp độ kế tiếp?] -> [Có] Thanh Fork: (Cập nhật hoàn thành cấp độ hiện tại // Mở khóa cấp độ kế tiếp trong bảng tien_do_cap_do) -> Thanh Join -> Hiển thị chúc mừng mở khóa cấp độ mới -> Kết thúc.")
    add_bullet(doc, "Sơ đồ Sequence (sd Thi tổng kết & Mở khóa cấp độ tiếp theo): ", "4 Lifelines: Lifeline1: Học viên, Giao diện, Xử lý, CSDL. Sau bước nộp bài, chấm điểm và lưu ket_qua_bai_kiem_tra/chi_tiet_bai_lam, sử dụng khung alt [Điểm >= diem_dat]: Gọi unlockNextLevel() cập nhật bảng tien_do_cap_do trong CSDL -> Trả thông báo mở khóa thành công / [Điểm < diem_dat]: Trả kết quả chưa đạt & giữ trạng thái khóa -> Hiển thị giao diện kết quả cho Học viên.")

    # ---------------------------------------------------------
    # 4.2.5
    # ---------------------------------------------------------
    add_heading_2(doc, "4.2.5. Quản lý bài giảng & Ngân hàng câu hỏi")
    add_callout_box(
        doc,
        "Đoạn văn lập luận mẫu (Copy đưa vào báo cáo Word):",
        "Mục này phản ánh vai trò biên soạn học liệu số và xây dựng kho tài nguyên khảo thí của Giảng viên đối với môn học được phân công phụ trách. Ở mức tổng quát, giảng viên thực hiện thêm, sửa, xóa bài học theo lộ trình, tải lên tệp âm thanh nghe nhìn, quản lý bảng từ vựng nòng cốt, cấu hình thời gian/điểm đạt của đề thi và xem trước đề thi. Đi sâu vào nghiệp vụ Tạo câu hỏi 4 kỹ năng vào đề thi, khi giảng viên chọn cấp độ mục tiêu, kỹ năng (Nghe, Nói, Đọc, Viết) và loại hình tương tác (Trắc nghiệm, Thu âm, Sắp xếp từ, Dịch câu) cùng danh sách đáp án tương ứng, hệ thống tiến hành kiểm tra tính hợp lệ, tự động phân giải mã đề thi của cấp độ đó (hoặc tự tạo mới đề thi nếu chưa có) và lưu đồng bộ câu hỏi cùng các đáp án vào cơ sở dữ liệu trong một giao dịch an toàn."
    )
    add_bullet(doc, "Sơ đồ Use Case cấp 1 (uc Quản lý bài giảng & Ngân hàng câu hỏi): ", "Actor Giảng viên. Use Case con: Quản lý bài học theo lộ trình, Quản lý từ vựng & Tải file audio, Tạo câu hỏi 4 kỹ năng, Cấu hình thông số đề thi, Xem trước nội dung đề thi.")
    add_bullet(doc, "Sơ đồ Use Case cấp 2 (uc Tạo câu hỏi 4 kỹ năng vào đề thi): ", "Actor Giảng viên. Bao gồm (<<include>>): Chọn cấp độ, kỹ năng & loại câu hỏi, Nhập nội dung & đáp án (hoặc câu mẫu phát âm / thứ tự từ), Phân giải mã đề thi mục tiêu, Lưu câu hỏi & Đáp án vào CSDL. Mở rộng (<<extend>>): Thông báo lỗi thiếu nội dung câu hỏi.")
    add_bullet(doc, "Sơ đồ Activity (Activity Tạo câu hỏi 4 kỹ năng vào đề thi): ", "2 Swimlane (Giảng viên | Hệ thống). Giảng viên chọn Thêm câu hỏi -> Hệ thống hiển thị form nhập theo cấp độ & loại câu hỏi -> Giảng viên nhập nội dung, câu mẫu/đáp án & bấm Lưu -> Hệ thống kiểm tra nội dung bắt buộc -> [Trống] Báo lỗi quay lại form | [Hợp lệ] -> Tự động phân giải ID đề thi (resolveExamId) -> Bắt đầu Transaction: Lưu bảng cau_hoi lấy ID -> Lưu danh sách vào bảng dap_an -> Commit Transaction -> Thông báo tạo câu hỏi thành công về cho Giảng viên -> Kết thúc.")
    add_bullet(doc, "Sơ đồ Sequence (sd Tạo câu hỏi 4 kỹ năng vào đề thi): ", "4 Lifelines: Lifeline1: Giảng viên, Giao diện, Xử lý, CSDL. Có khung loop nhập liệu, khung alt kiểm tra nội dung hợp lệ, bước gọi resolveExamIdForLevelAndSkill() tới CSDL, và khung giao dịch tuần tự INSERT cau_hoi -> lấy questionId -> lặp INSERT dap_an -> trả kết quả thành công.")

    # ---------------------------------------------------------
    # 4.2.6
    # ---------------------------------------------------------
    add_heading_2(doc, "4.2.6. Báo cáo năng lực & Luyện lại câu sai")
    add_callout_box(
        doc,
        "Đoạn văn lập luận mẫu (Copy đưa vào báo cáo Word):",
        "Mục này đặc tả tính năng khai thác dữ liệu kết quả học tập nhằm giúp Học viên tự nhận diện điểm yếu để cải thiện và hỗ trợ Giảng viên, Quản trị viên nắm bắt khó khăn chung của người học. Ở mức tổng quát, học viên theo dõi biểu đồ Radar cân bằng 4 kỹ năng kèm cảnh báo kỹ năng yếu nhất và danh sách các câu từng làm sai; trong khi Giảng viên và Quản trị viên theo dõi Dashboard biểu đồ cột tỷ lệ làm sai theo từng kỹ năng kết hợp bộ lọc môn học/cấp độ và bảng Top 10 câu hỏi có tỷ lệ sai cao nhất. Đi sâu vào nghiệp vụ Làm lại câu hỏi sai (Redo Mistakes), khi học viên chọn luyện lại một câu hỏi từ ngân hàng lỗi sai cá nhân và gửi đáp án mới, hệ thống tự động chấm điểm theo đúng định dạng của câu hỏi đó. Nếu trả lời chính xác, hệ thống cập nhật trạng thái từ sai thành đúng trong bảng chi tiết bài làm, giúp học viên khắc phục lỗ hổng kiến thức và cải thiện điểm số năng lực trên biểu đồ Radar."
    )
    add_bullet(doc, "Sơ đồ Use Case cấp 1 (uc Báo cáo năng lực & Thống kê điểm yếu): ", "3 Actors. Học viên nối với: Xem biểu đồ Radar 4 kỹ năng (<<extend>> Cảnh báo kỹ năng yếu nhất), Xem danh sách câu từng làm sai, Làm lại câu hỏi sai. Giảng viên & Quản trị viên nối với: Xem thống kê tỷ lệ sai theo kỹ năng (<<extend>> Lọc theo môn & cấp độ), Xem Top 10 câu hỏi sai nhiều nhất.")
    add_bullet(doc, "Sơ đồ Use Case cấp 2 (uc Làm lại câu hỏi sai): ", "Actor Học viên. Bao gồm (<<include>>): Xem câu hỏi trong ngân hàng lỗi sai, Nhập/Chọn/Thu âm lại câu trả lời, Chấm điểm đáp án luyện lại, Cập nhật trạng thái đã khắc phục. Mở rộng (<<extend>>): Thông báo chưa chính xác & Nhắc thử lại.")
    add_bullet(doc, "Sơ đồ Activity (Activity Làm lại câu hỏi sai): ", "2 Swimlane (Học viên | Hệ thống). Học viên bấm 'Luyện lại câu này' -> Hệ thống truy vấn câu hỏi & hiển thị giao diện làm lại theo loại câu hỏi -> Học viên nhập/chọn/thu âm đáp án & bấm Kiểm tra -> Hệ thống chấm đáp án -> Kiểm tra [Trả lời đúng?] -> [Đúng] Cập nhật ket_qua_dung_sai = 1 trong bảng chi_tiet_bai_lam -> Thông báo khắc phục thành công & Quay lại Báo cáo năng lực | [Sai] Giữ nguyên trạng thái sai -> Thông báo đáp án chưa đúng và gợi ý làm lại -> Kết thúc.")
    add_bullet(doc, "Sơ đồ Sequence (sd Làm lại câu hỏi sai): ", "4 Lifelines: Lifeline1: Học viên, Giao diện, Xử lý, CSDL. 1-4: Lấy thông tin câu hỏi sai & hiển thị -> 5-6: Học viên gửi đáp án luyện lại (redoQuestionPost) -> 7: Tự gọi chấm điểm theo loại câu hỏi (trắc nghiệm/thu âm/sắp xếp/dịch) -> Khung alt [Đáp án đúng]: (8: UPDATE chi_tiet_bai_lam SET ket_qua_dung_sai = 1 trên CSDL -> 9: Trả trạng thái thành công -> 10: Thông báo khắc phục thành công cho Học viên) / [Đáp án sai]: (11: Trả thông báo chưa chính xác -> 12: Hiển thị nhắc thử lại cho Học viên).")

    # =========================================================
    # PHẦN 4: NHỮNG LƯU Ý "ĂN ĐIỂM" & LỖI TRONG BÀI MẪU CẦN TRÁNH
    # =========================================================
    add_heading_1(doc, "PHẦN 4: 4 LỖI NHỎ TRONG BÀI MẪU CẦN TRÁNH KHI VẼ SƠ ĐỒ")
    add_body_p(
        doc,
        "Mặc dù cấu trúc báo cáo mẫu rất tốt, nhưng vẫn tồn tại vài sơ sót kỹ thuật nhỏ về ký hiệu UML. Khi vẽ cho đồ án của mình, bạn nên khắc phục triệt để 4 điểm sau để đạt điểm tối đa trước hội đồng:"
    )
    add_bullet(
        doc,
        "1. Đúng chiều mũi tên <<include>> và <<extend>> trong Use Case: ",
        "Use Case Chính - - <<include>> - -> Use Case Bắt buộc (mũi tên hướng TỚI phần được bao gồm). Ngược lại, Use Case Mở rộng/Báo lỗi - - <<extend>> - -> Use Case Chính (mũi tên hướng VỀ Use Case chính). Trong bài mẫu đôi chỗ vẽ ngược mũi tên <<include>>, bạn lưu ý không lặp lại lỗi này."
    )
    add_bullet(
        doc,
        "2. Đặt tên đồng bộ 100% giữa 3 loại sơ đồ: ",
        "Tên Use Case cấp 2 phải trùng khớp từng chữ với tiêu đề của Activity Diagram và tiêu đề khung sd của Sequence Diagram (ví dụ: 'Làm bài kiểm tra đầu vào' -> 'Activity Làm bài kiểm tra đầu vào' -> 'sd Làm bài kiểm tra đầu vào')."
    )
    add_bullet(
        doc,
        "3. Nhất quán thuật ngữ và chính tả tiếng Việt: ",
        "Thống nhất xuyên suốt 4 cụm từ chuẩn của hệ thống: Học viên – Giảng viên – Quản trị viên – Hệ thống (tránh viết lẫn lộn giữa 'học sinh', 'học viên', 'người dùng' hay 'xử lí' và 'xử lý')."
    )
    add_bullet(
        doc,
        "4. Kiểm tra điểm kết thúc trên Activity Diagram: ",
        "Mọi nhánh thông báo lỗi hoặc từ chối (như 'Thông báo email trùng', 'Thông báo chưa đạt') sau khi rẽ nhánh từ làn Hệ thống đều phải có mũi tên trả thông báo về làn của Người dùng (Học viên/Giảng viên/Admin) rồi mới nối tới nút kết thúc (End), không để kết thúc cụt lơ lửng ở làn Hệ thống."
    )

    out_dir = r"c:\laragon\www\QuanLyNgoaiNgu\bao_cao_forms"
    os.makedirs(out_dir, exist_ok=True)
    out_path = os.path.join(out_dir, "Huong_Dan_UseCase_Activity_Sequence.docx")
    doc.save(out_path)
    print("Saved DOCX successfully at:", out_path)


if __name__ == "__main__":
    build_document()
