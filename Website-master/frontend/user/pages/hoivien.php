<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="Description" content="Enter your description here"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../../assets/css/hoivien.css">
    <title>Hội viên</title>
</head>
<body>

    <!--Start Header-->
    <?php include '../includes/header.php'; ?>
    <!--End Header-->

    <!--Start Member-->
    <main class="member" id="member">
        <!--Start Slider-->
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="../../../assets/images/slider/slide-1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="../../../assets/images/slider/slide-2.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="../../../assets/images/slider/slide-3.jpg" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
        <!--End Slider-->

        <div class="container">
            <aside class="sidebar">
                <h2>HỘI VIÊN</h2>
                <ul class="sidebar-menu">
                    <li><a href="#" class="faq">Câu hỏi thường gặp (FAQ)</a></li>
                    <li><a href="#" class="terms-member">Điều khoản và điều kiện chương trình hội viên</a></li>
                    <li><a href="#" class="terms-card">Điều khoản & Điều kiện Thẻ trả trước</a></li>
                </ul>
            </aside>
            <main class="main-content">
                <div class="content active" id="faq">
                    <h1><b>CÂU HỎI THƯỜNG GẶP (FAQ)</b></h1>
                    <div class="faq-item">
                        <h3 class="faq-question">
                            Làm sao để tôi có thể đăng ký thành viên Phúc Long sau khi đặt hàng?
                            <i class="faq-icon fas fa-chevron-down"></i>
                        </h3>
                        <p class="faq-answer">Bạn vui lòng truy cập <a href="https://phuclong.com.vn/">https://phuclong.com.vn</a> để đăng ký thành viên</p>
                    </div>
                    <div class="faq-item">
                        <h3 class="faq-question">
                            Điểm là gì?
                            <i class="faq-icon fas fa-chevron-down"></i>
                        </h3>
                        <p class="faq-answer">Với mỗi 10,000 đồng chi trả cho thức uống, bánh và sản phẩm tại hệ thống cửa hàng Phúc Long hoặc qua website Order.phuclong.com.vn, bạn sẽ tích luỹ được 1 điểm tương ứng.<br>Ví dụ: Hóa đơn 50.000 đồng = 5 điểm Thành viên Phúc Long.<br><br>Điểm sẽ được làm tròn đến số chẵn thấp hơn gần nhất trên hoá đơn và sẽ không được bảo tồn phần dư cho giao dịch sau đó.<br>Ví dụ: Hóa đơn 52.000 đồng = 5 điểm Thành viên Phúc Long.</p>
                    </div>
                    <div class="faq-item">
                        <h3 class="faq-question">
                            Tôi có thể tích điểm như thế nào?
                            <i class="faq-icon fas fa-chevron-down"></i>
                        </h3>
                        <p class="faq-answer">Hiện tại, Phúc Long Coffee & Tea áp dụng tích điểm khi bạn xuất trình Thẻ Thành viên, mã vạch Barcode trên Web và đọc SĐT tại hệ thống cửa hàng Phúc Long<br><br>Bạn đăng nhập thành viên trên web https://phuclong.com.vn/ và xuất trình mã vạch Barcode ở mục TÀI KHOẢN trên Web cho nhân viên để tích điểm trước khi thanh toán và ra bill.<br><br>Chúng tôi sẽ không giải quyết bất kì trường hợp khiếu nại nào liên quan đến việc tích điểm cho bạn nếu bạn không xuất trình Thẻ Thành viên, Barcode trên Web app hoặc đọc SĐT trước khi thanh toán và hóa đơn đã được in ra.</p>
                    </div>
                    <div class="faq-item">
                        <h3 class="faq-question">
                            Tôi có thể sử dụng ảnh chụp màn hình mã vạch Barcode để tích điểm không?
                            <i class="faq-icon fas fa-chevron-down"></i>
                        </h3>
                        <p class="faq-answer">Chúng tôi không chấp nhận bất kì hình thức thay thế nào khác như: ảnh chụp màn hình, hình scan, hình photo, ứng dụng giả lập... và các hình thức tương tự khác mà không cần phải giải thích lý do.<br>Mã vạch sẽ thay đổi mới liên tục, vì vậy bạn vui lòng xuất trình mã vạch mới nhất.</p>
                    </div>

                    <div class="faq-item">
                        <h3 class="faq-question">
                            Điểm tích lũy và điểm đổi quà là gì?
                            <i class="faq-icon fas fa-chevron-down"></i>
                        </h3>
                        <p class="faq-answer">Hiện tại hệ thống thành viên Phúc Long sẽ có 2 loại điểm bao gồm: điểm tích lũy và điểm đổi quà.<br>- Điểm tích lũy là điểm để xét hạng mức của thành viên, lên hạng hoặc hạ hạng như đã đề cập trong Điều khoản & Điều kiện của chương trình Thẻ Thành viên Phúc Long<br>- Điểm đổi quà là điểm để đổi nước, cứ 100 điểm bạn sẽ được đổi 1 ly nước miễn phí size vừa (không hỗ trợ bù tiền upsize)</p>
                    </div>

                    <div class="faq-item">
                        <h3 class="faq-question">
                            Cách sử dụng điểm đổi quà?
                            <i class="faq-icon fas fa-chevron-down"></i>
                        </h3>
                        <p class="faq-answer">Cách đổi quà: Bạn liên hệ thu ngân để yêu cầu đổi quà và xuất trình mã vạch barcode mới nhất trên web để được hỗ trợ. Không áp dụng đổi quà bằng hình thức đọc SĐT</p>
                    </div>

                    <div class="faq-item">
                        <h3 class="faq-question">
                            Sau khi đổi quà thì có bị ảnh hưởng điểm tích lũy không?
                            <i class="faq-icon fas fa-chevron-down"></i>
                        </h3>
                        <p class="faq-answer">Sau khi đổi quà thì hệ thống chỉ trừ trên điểm đổi quà để bạn biết được mình còn lại bao nhiêu ly nước tặng, việc trừ điểm này không ảnh hưởng đến số điểm tích lũy để xét hạng</p>
                    </div>

                    <div class="faq-item">
                        <h3 class="faq-question">
                            Điểm đổi quà có bị hết hạn sử dụng không?
                            <i class="faq-icon fas fa-chevron-down"></i>
                        </h3>
                        <p class="faq-answer">Điểm đổi quà có hạn sử dụng là 1 năm kể từ ngày bạn mua hàng. Bạn vui lòng theo dõi ngày hết hạn trên web https://phuclong.com.vn/</p>
                    </div>
                </div>
                <div class="content terms-member" id="terms-member">
                    <h1><b>ĐIỀU KHOẢN & ĐIỀU KIỆN HỘI VIÊN PHÚC LONG</b></h1>
                    <p><b>I.GIỚI THIỆU CHUNG</b></p>
                    <p>1.1 Điều khoản và Điều kiện này (“ĐKĐK”) do Công ty Cổ phần Phúc Long Heritage (“Công ty”) phát hành và áp dụng đối với Khách hàng tham gia Chương trình Thành viên Phúc Long (“Chương trình”) và các đối tác của Công ty tham gia Chương trình (“Đối tác”).Để làm rõ, Đối tác bao gồm Công ty Cổ phần Dịch vụ Thương mại Tổng hợp WinCommerce và các đối tác khác tham gia Chương trình (nếu có).</p>
                    <p>1.2 Bằng việc tham gia Chương trình, Khách hàng xác nhận đã đọc, hiểu và đồng ý với ĐKĐK này và toàn bộ các chính sách, địa điểm áp dụng của Chương trình được công bố công khai trên (i) website https://phuclong.com.vn, hoặc (ii) kênh khác thuộc sở hữu/phát triển/tài trợ bởi Công ty, hoặc (iii) một hình thức khác theo quy định của Chương trình và chính sách của Công ty (sau đây gọi chung là “Kênh thông tin”). Khách hàng lưu ý đọc kỹ tất cả ĐKĐK và tìm hiểu các thông tin liên quan khác khi tham gia Chương trình. Nếu Khách hàng là người dưới 15 (mười lăm) tuổi hoặc có khó khăn trong nhận thức, làm chủ hành vi hoặc hạn chế năng lực hành vi dân sự theo quy định của pháp luật, Khách hàng cần được đồng ý của cha, mẹ hoặc người giám hộ/người đại diện theo pháp luật, tùy từng trường hợp, để đăng ký tham gia Chương trình và mở Tài khoản. Trong trường hợp này, cha, mẹ, người giám hộ/người đại diện theo pháp luật của Khách hàng cần hỗ trợ để Khách hàng hiểu rõ, đồng ý và thay mặt chấp thuận những ĐKĐK này và chịu trách nhiệm đối với toàn bộ quá trình sử dụng Tài khoản. Nếu Khách hàng chưa chắc chắn về độ tuổi hoặc năng lực hành vi dân sự của mình hoặc chưa hiểu rõ các ĐKĐK này hoặc quy định pháp luật có liên quan áp dụng cho độ tuổi hoặc năng lực hành vi dân sự của mình, vui lòng không đăng ký, kích hoạt và sử dụng Tài khoản cho đến khi được sự đồng ý từ cha, mẹ hoặc người giám hộ/người đại diện theo pháp luật.</p>
                    <p> 1.3 Tùy thuộc kế hoạch triển khai Chương trình tại từng thời điểm, ĐKĐK này và các chính sách của Chương trình có thể được sửa đổi, điều chỉnh hoặc chấm dứt tùy theo quyết định của Công ty và những thay đổi này sẽ được cập nhật trên Kênh thông tin của Chương trình.</p>
                    <p>1.4 Mọi thắc mắc, thông báo hoặc khiếu nại, vui lòng liên hệ theo thông tin dưới đây (thông tin này có thể được thay đổi tùy từng thời điểm và cập nhật trên Kênh thông tin):</p>
                    <p><b>Công ty Cổ phần Phúc Long Heritage</b></p>
                    <p>Địa chỉ: Phòng 702, Tầng 7, Tòa nhà Central Plaza, Số 17 Lê Duẩn, Phường Bến Nghé, Quận 1, Thành phố Hồ Chí Minh, Việt Nam</p>
                    <p>Tổng đài: 18006779</p>
                    <p>Email: customerservice@phuclong.masangroup.com</p>
                    <p><b>II.CÁCH THỨC THAM GIA VÀO CHƯƠNG TRÌNH THÀNH VIÊN PHÚC LONG</b></p>
                    <p>2.1 Khách hàng tham gia Chương trình Thành viên Phúc Long là cá nhân và thuộc một trong các đối tượng như sau:</p>
                    <p>(i) Khách hàng đang là Hội viên Win theo Điều khoản và Điều kiện do Công ty Cổ phần Dịch vụ Thương mại Tổng hợp WinCommerce quy định tại Phụ lục I đính kèm ĐKĐK này (“Hội viên Win”).<br>(ii) Khách hàng đồng thời đăng ký tài khoản Thành viên Phúc Long và tài khoản Hội viên Win.<br>(iii) Khách hàng đang sở hữu tài khoản Thành viên Phúc Long và đồng ý đăng ký tài khoản Hội viên Win (Khách hàng đang sở hữu tài khoản Thành viên Phúc Long thực hiện đăng ký tài khoản Hội viên Win Tại đây để được hưởng tiếp các quyền lợi thành viên tại Phúc Long).</p>
                    <p>2.2 Khách hàng đáp ứng tiêu chí quy định tại Điều 2.1 ĐKĐK thực hiện các cách thức dưới đây để tham gia Chương trình Thành viên Phúc Long:<br>(i) Xác thực qua tin nhắn SMS</p><br>
                    <p><b>Bước 1:</b> Khách hàng cung cấp số điện thoại di động thuộc sở hữu của Khách hàng để Công ty gửi thông tin về Chương trình Thành viên Phúc Long cho Khách hàng qua tin nhắn SMS.</p>
                    <p><b>Bước 2:</b> Để đăng ký và xác nhận tham gia Chương trình Thành viên Phúc Long, Khách hàng cung cấp cho nhân viên của Công ty thông tin Giấy tờ pháp lý cá nhân (gồm họ tên, số chứng minh nhân dân (“CMND”)/căn cước công dân (“CCCD”)/Hộ chiếu) và mã OTP mà Công ty gửi đến số điện thoại di động của Khách hàng.</p><br>
                    <p>(ii) Xác thực qua website của Phúc Long (áp dụng với Khách hàng đang sở hữu Tài khoản Thành viên Phúc Long) Khách hàng có thể truy cập website https://order.phuclong.com.vn/hoi-vien-win-phuc-longđể hoàn thành đăng ký Hội viên Win theo hướng dẫn và tiếp tục tham gia Chương trình Thành viên Phúc Long.</p>
                    <p>(iii) Hình thức, cách thức đăng ký tham gia Chương trình Thành viên Phúc Long có thể được thay đổi tùy theo quyết định của Công ty tại từng thời điểm và công bố công khai trên Kênh thông tin.</p>
                    <p>2.3 Bằng việc xác nhận tham gia trở thành Hội viên Win khi đã và đang là thành viên Phúc Long, thì Khách hàng đồng ý để Công Ty Cổ Phần Phúc Long Heritage chuyển các thông tin họ tên và số điện thoại mà Khách hàng đã cung cấp trong Chương trình cho Công Ty Cổ Phần Dịch Vụ Thương Mại Tổng Hợp Wincommerce để đăng ký Hội Viên Win và Khách hàng vẫn tiếp tục được hưởng các ưu đãi của chương trình Hội viên Phúc Long.</p>
                    <p>2.4 Khách hàng đã và đang là hội viên của chương trình Hội viên Win và Thành viên Phúc Long, nếu đến thời điểm chương trình Hội Viên Win được nâng cấp hoặc có sự thay đổi hệ thống, thì các thông tin Thành viên Phúc Long sẽ chấm dứt và xóa khỏi hệ thống.</p>
                    <p><b>III.QUYỀN VÀ NGHĨA VỤ</b></p>
                    <p><b>3.1 Quyền và nghĩa vụ của Khách hàng</b></p>
                    <p>(iv) Khách hàng được tích điểm để hưởng các ưu đãi, quyền lợi theo Chương trình Thành viên Phúc Long như quy định tại Phụ lục II của ĐKĐK này. Để tránh nhầm lẫn, các ưu đãi từ Chương trình Thành viên Phúc Long sẽ không được áp dụng đồng thời với các Chương trình khuyến mại khác do Công ty trực tiếp hoặc phối hợp với bên thứ ba khác thực hiện.</p>
                    <p>(v) Khách hàng hiểu, cam kết và bảo đảm là chủ sử dụng duy nhất của Tài khoản và số điện thoại di dộng sử dụng để đăng ký Tài khoản. Khách hàng có trách nhiệm tự bảo quản và bảo mật thông tin cá nhân của mình. Công ty khuyến cáo Khách hàng cần lưu ý đối với các tin nhắn rác, cuộc gọi rác và/hoặc email rác, lừa đảo và không chia sẻ thông tin Tài khoản với tài khoản email tới từ các địa chỉ khác với địa chỉ email hoặc thông tin liên lạc quy định tại Điều 1.4. Khách hàng tự chịu trách nhiệm nếu không thực hiện đúng quy định này.</p>
                    <p>(vi) Khách hàng cam kết tuân thủ đúng các ĐKĐK này.</p>
                    <p>(vii) Trường hợp Khách hàng muốn thay đổi thông tin đăng ký Tài khoản, Khách hàng có nghĩa vụ cập nhật thông tin qua Tổng đài như quy định tại Điều 1.4 nói trên. Công ty sẽ không chịu bất kỳ trách nhiệm nào liên quan đến việc Khách hàng không được hưởng ưu đãi, lợi ích từ Chương trình nếu Khách hàng không thực hiện đúng quy định trên.</p>
                    <p>(viii) Khách hàng tự chịu trách nhiệm cho bất kỳ và tất cả các chi phí, thuế, phí, khiếu nại hoặc nợ phải trả (nếu có) phát sinh từ việc Khách hàng được hưởng các lợi ích từ Chương trình.</p>
                    <p>(ix) Mọi thắc mắc, thông báo hay khiếu nại của Khách hàng phải được thực hiện thông qua địa chỉ liên hệ quy định tại Điều 1.4.</p>
                    <p>(x) Chịu trách nhiệm hoàn trả và bồi thường cho Công ty/Đối tác liên quan đến các khiếu nại, tổn thất, thiệt hại, khoản phạt và các chi phí tổn liên quan do Công ty/Đối tác phải gánh chịu phát sinh từ việc Khách hàng không tuân thủ đầy đủ ĐKĐK hoặc bất kỳ chính sách của Chương trình hoặc hướng dẫn được tham chiếu theo đây và/hoặc sử dụng không đúng ưu đãi của Chương trình.</p>
                    <p>(xi) Khách hàng đồng ý cho phép Công ty thực hiện thông báo hoặc trao đổi liên lạc qua SMS hoặc cuộc gọi theo số điện thoại Khách hàng đăng ký. Khách hàng cũng đồng ý rằng bằng việc gọi điện thoại đến hoặc nhận điện thoại từ Công ty hoặc bất kỳ bên thứ ba nào được Công ty ủy quyền, Công ty hoặc bên thứ ba được Công ty ủy quyền có quyền ghi âm nội dung trao đổi của Khách hàng qua điện thoại để nâng cao chất lượng dịch vụ. Nội dung trao đổi được ghi âm như nói trên hoặc nội dung tin nhắn SMS có thể được Công ty sử dụng cho mục đích của Chương trình Thành viên Phúc Long, bao gồm cả việc giải quyết các thắc mắc, khiếu nại của Khách hàng.</p>
                    <p><b>IV.MIỄN TRỪ TRÁCH NHIỆM</b></p>
                    <p>Ngoài các quy định khác của ĐKĐK này, Công ty/Đối tác được miễn trách nhiệm trong các trường hợp dưới đây:</p>
                    <p>(i) Hệ thống xử lý dữ liệu, phần mềm, hệ thống truyền tín hiệu gặp sự cố, bị lỗi, bị tấn công hoặc vì bất kỳ lý do khách quan nào khác nằm ngoài tầm kiểm soát của Công ty/Đối tác.</p>
                    <p>(ii) Khách hàng bị đánh cắp/lộ thông tin Tài khoản mà Khách hàng không thông báo ngay cho Công ty.</p>
                    <p>(iii) Các tổn thất, tranh chấp, khiếu kiện, khiếu nại và các trách nhiệm pháp lý khác phát sinh từ việc Khách hàng vi phạm bất kỳ quy định của ĐKĐK và/hoặc chính sách của Chương trình.</p>
                    <p>(iv) Trường hợp bất khả kháng theo quy định của pháp luật.</p>
                    <p><b>V.CHẤM DỨT QUYỀN LỢI THÀNH VIÊN</b></p>
                    <p>Quyền lợi của Khách hàng theo Chương trình Thành viên Phúc Long có giá trị vô thời hạn, trừ khi bị chấm dứt trong các trường hợp sau:</p>
                    <p>(i) Khách hàng gửi yêu cầu chấm dứt cho Công ty qua địa chỉ liên hệ quy định tại Điều 1.4 để được hướng dẫn.</p>
                    <p>(ii) Khách hàng vi phạm bất kỳ quy định của ĐKĐK và/hoặc chính sách của Chương trình.</p>
                    <p>(iii) Khi Chương trình bị chấm dứt vì bất cứ lý do gì.</p>
                    <p>(iv) Công ty thực hiện quyền chấm dứt Chương trình bằng cách thông báo trước cho Khách hàng theo Điều 3.2(vii).</p>
                    <p>(v) Chấm dứt trong các trường hợp khác theo quy định của ĐKĐK và chính sách của Chương trình.</p>
                    <p><b>VI.CHÍNH SÁCH BẢO MẬT VÀ CHIA SẺ THÔNG TIN</b></p>
                    <p>Khách hàng đồng ý cho Công ty và/hoặc Đối tác khởi tạo, thu thập, lưu trữ, duy trì và cập nhật các dữ liệu thông tin cá nhân, và các thông tin khác liên quan đến Khách hàng do Khách hàng cung cấp và cập nhật và/hoặc do Công ty và/hoặc Đối tác có được trong quá trình thực hiện Chương trình (“Dữ liệu cá nhân”). Bằng việc tham gia Chương trình Thành viên Phúc Long, Khách hàng đồng ý cho Công ty cùng các Đối tác trong Chương trình sử dụng các Dữ liệu cá nhân cho mục đích nghiên cứu, xây dựng, phát triển và quảng bá Chương trình, bao gồm nhưng không giới hạn ở việc xây dựng và triển khai các Chương trình khuyến mại/ưu đãi cho Khách hàng, hợp tác và chia sẻ Dữ liệu cá nhân với các bên thứ ba cho mục đích nghiên cứu thị trường, xây dựng chân dung đối tượng khách hàng tiềm năng, hỗ trợ thiết kế, cải tiến Chương Trình, và giới thiệu, quảng cáo các hàng hóa/dịch vụ/chương trình khuyến mại/ưu đãi của Công ty/Đối tác. Tất cả các Dữ liệu cá nhân sẽ được bảo vệ và được sử dụng bởi Công ty theo quy định tại ĐKĐK này, Chính sách bảo mật dữ liệu cá nhân của Công ty và các quy định của pháp luật.</p>
                    <p><b>VII.LUẬT ĐIỀU CHỈNH VÀ GIẢI QUYẾT TRANH CHẤP</b></p>
                    <p><b>7.1 Luật điều chỉnh</b></p>
                    <p>ĐKĐK này sẽ được điều chỉnh bởi pháp luật Việt Nam.</p>
                    <p><b>7.2 Giải quyết tranh chấp</b></p>
                    <p>Tất cả các mâu thuẫn, khiếu nại hoặc tranh chấp phát sinh từ hoặc liên quan đến ĐKĐK này trước tiên sẽ giải quyết thông qua đàm phán và thương lượng trên tinh thần thiện chí, hợp tác. Trường hợp Các Bên khôngthỏa thuận được trong vòng 30 (ba mươi) ngày kể từ khi ngày phát sinh tranh chấp thì một trong Các Bên có quyền đưa tranh chấp ra Tòa án nhân dân có thẩm quyền tại Việt Nam để giải quyết theo quy định của pháp luật.</p>
                    <p>Khách hàng vui lòng tham khảo Điều Khoản và Điều Kiện chương trình hội viên Win tại: https://winmart.vn/t&c</p>
                    <h3><b>TÍCH LŨY ĐIỂM HỘI VIÊN</b></h3>
                    <p>Có tất cả 2 loại điểm:</p>
                    <p><b>Điểm đổi quà:</b> dùng để đổi điểm lấy quà</p>
                    <p><b>Điểm tích lũy:</b> là tổng điểm được tính bằng với tổng số tiền trên hóa đơn mỗi khách hàng đã mua sắm tại hệ thống trong 12 tháng gần nhất, dùng để xét hạng mức thẻ (Diamond,VIP, Member)
                    <p>Tỷ lệ quy đổi điểm khả dụng (Điểm đổi quà) và điểm tích lũy: 10.000 đồng = 1 điểm</p>
                    <p><b>Lưu ý:</b></p>
                    <p>Sau khi trở thành thành viên Phúc Long:</p>
                    <p>Điểm đổi quà chỉ được tính kể từ hóa đơn đầu tiên.</p>
                    <p>Điểm đổi quà có hạn sử dụng là 1 năm kể từ ngày tích điểm đó.</p>
                    <p>Điểm đổi quà được sử dụng bằng barcode (không áp dụng cho trường hợp đọc số điện thoại).</p>
                    <p>Chỉ áp dụng tích lũy điểm khi khách hàng thực hiện giao dịch tại website Phúc Long và trực tiếp tại hệ thống cửa hàng Phúc Long trên toàn quốc (ngoại trừ cửa hàng tại Sân Bay, Winmart, Winmart+, WiN, Preminum)</p>
                    <p>Điểm đổi quà sẽ dùng để đổi quà Phúc Long. Điểm đổi quà chỉ được đổi quà trực tiếp tại hệ thống cửa hàng cửa hàng Phúc Long (ngoại trừ Phúc Long Sân Bay Tân Sơn Nhất, Winmart, Winmart+, WiN, Phúc Long Premium Xuân Thủy)</p>
                    <p>Điểm khả dụng (Điểm đổi quà) hay Điểm tích lũy KHÔNG ĐƯỢC ÁP DỤNG chung với các hình thức phi tiền mặt như voucher, e-voucher, coupon, e-coupon, phiếu quà tặng… và các chương trình khuyến mãi khác.</p>
                    <p>Xuất trình mã vạch (barcode) trên tài khoản web trước khi giao dịch tại cửa hàng để được tích điểm và hưởng các ưu đãi (nếu có).Công ty Phúc Long Heritage sẽ KHÔNG giải quyết các khiếu nại về điểm và/hoặc các ưu đãi Thành viên có liên quan trong các trường hợp sau:</p>
                    <p>Khách hàng không cung cấp mã vạch (barcode) tại cửa hàng</p>
                    <p>Khách hàng chụp màn hình mã vạch (barcode)</p>
                    <p>Khách hàng đặt hàng qua số Hotline Cửa hàng</p>
                    <p>Khách hàng không sử dụng đúng số điện thoại đã đăng ký thành viên khi mua trực tiếp tại cửa hàng</p>
                    <p>Khách mua hàng trên website: Khi tiến hành đặt mua hàng hóa trên website, Khách hàng nhập thông tin và xác nhận đơn đặt hàng thì hệ thống sẽ căn cứ trên thông tin của Khách hàng (số điện thoại) để tự động tích điểm cho Khách hàng là Thành viên Phúc Long.</p>
                    <p>Điểm sẽ được tích lũy ngay lập tức khi hoàn tất việc giao hàng và Khách hàng có thể sử dụng điểm tích lũy để hưởng các ưu đãi sau khi hệ thống xác nhận tích điểm thành công.</p>
                </div>
                <div class="content terms-card" id="terms-card">
                    <h1><b>ĐIỀU KHOẢN & ĐIỀU KIỆN THẺ TRẢ TRƯỚC</b></h1>
                    <p><b><i>Cập nhật ngày: 31.08.2022</i></b></p>
                    <p>VUI LÒNG ĐỌC KỸ NHỮNG ĐIỀU KHOẢN & ĐIỀU KIỆN SỬ DỤNG NÀY. BẰNG CÁCH TRUY CẬP HAY THAM GIA VÀO CHƯƠNG TRÌNH THẺ THANH TOÁN TRẢ TRƯỚC PHÚC LONG, BẠN ĐỒNG Ý BỊ RÀNG BUỘC BỞI NHỮNG ĐIỀU KHOẢN & ĐIỀU KIỆN SỬ DỤNG NÀY VÀ TẤT CẢ CÁC ĐIỀU KHOẢN ĐƯỢC KẾT HỢP BẰNG VIỆC THAM CHIẾU. NẾU BẠN KHÔNG ĐỒNG Ý VỚI NHỮNG ĐIỀU KHOẢN & ĐIỀU KIỆN SỬ DỤNG NÀY, VUI LÒNG KHÔNG THAM GIA VÀO CHƯƠNG TRÌNH THẺ THANH TOÁN TRẢ TRƯỚC PHÚC LONG KỂ TỪ BÂY GIỜ.</p>
                    <p>Các Điều khoản & Điều kiện Sử dụng này được áp dụng đối với việc bạn truy cập và tham gia vào chương trình Thẻ Thanh Toán Trả Trước Phúc Long do Công ty Cổ Phần Phúc Long Heritage thực hiện. Các Điều khoản & Điều kiện Sử dụng này không làm thay đổi theo bất cứ cách nào các điều khoản hoặc điều kiện của bất cứ thỏa thuận nào khác mà bạn có thể giao kết với Phúc Long về các sản phẩm và dịch vụ khác.</p>
                    <p>Phúc Long cũng có quyền thay đổi, chỉnh sửa và/hoặc loại bỏ chương trình Thẻ Thanh Toán Trả Trước Phúc Long và/hoặc tất cả hoặc bất cứ phần nào của các Điều khoản & Điều kiện sử dụng này hoặc bất cứ chính sách, hướng dẫn liên quan đến Thẻ Thanh Toán Trả Trước Phúc Long tại bất cứ thời điểm nào và theo quyền quyết định chỉ riêng của Phúc Long đưa ra.</p>
                    <p>Bất cứ thay đổi hoặc sửa đổi nào sẽ có hiệu lực ngay khi được đăng tải tại trang chủ hoặc/và trang Fanpage chính thức của Phúc Long tại www.order.phuclong.com.vn và https://www.facebook.com/phuclongcoffeeandtea, và bạn có thể khước từ bất cứ quyền nào mà bạn có thể có để nhận được thông báo cụ thể về những thay đổi hoặc sửa đổi đó.</p>
                    <p>Sự tham gia của bạn vào chương trình Thẻ Thanh Toán Trả Trước Phúc Long chính là việc xác nhận sự chấp nhận của bạn về các Điều khoản & Điều kiện Sử dụng này và bất cứ thay đổi hoặc sửa đổi nào; Do vậy, bạn phải thường xuyên kiểm tra và xem các Điều khoản & Điều kiện Sử dụng để có thể hiểu rõ các điều khoản và điều kiện áp dụng cho chương trình Thẻ Thanh Toán Trả Trước Phúc Long. Nếu bạn không đồng ý các Điều khoản & Điều kiện Sử dụng này, bạn phải chấm dứt việc tham gia vào chương trình Thẻ Thanh Toán Trả Trước Phúc Long.</p>
                    <p>Chương trình Thẻ Thanh Toán Trả Trước Phúc Long dành cho việc sử dụng cá nhân. Việc sử dụng cho mục đích thương mại dưới mọi hình thức được xem như bị cấm. Chương trình này không nhằm tới và cũng không được dự liệu cho việc sử dụng bởi bất cứ người nào dưới 18 tuổi. Xin vui lòng xem kỹ Chính Sách Quyền Riêng Tư tại trang chủ của Phúc Long để hiểu cách chúng tôi thu thập, sử dụng, tiết lộ các thông tin về khách hàng (bạn) và cách để cập nhật hoặc thay đổi thông tin cá nhân của bạn cũng như cách chúng tôi liên lạc với bạn.</p>
                    <h4><b>Tham gia Thẻ Thanh Toán Trả Trước Phúc Long</b></h4>
                    <p>Bạn có thể mua thẻ ngay tại quầy thu ngân với mệnh giá sau:</p>
                    <p>Thẻ Thanh Toán Trả Trước Phúc Long mệnh giá 1.000.000 Đ</p>
                    <p>Xé phong bì và đưa thẻ cho thu ngân kiểm tra lại số tiền hiện tại có trong thẻ đúng với mệnh giá thẻ đã mua.</p>
                    <p>Thẻ sẽ được kích hoạt thời hạn sử dụng 12 tháng kể từ ngày mua thẻ.</p>
                    <p><i>Lưu ý:</i></p>
                    <p><i>Bạn chỉ được mua Thẻ Thanh Toán Trả Trước Phúc Long bằng: tiền mặt, thẻ ATM và ví điện tử. Không áp dụng thanh toán bằng Thẻ Tín Dụng, Voucher, SamsungPay hoặc các hình thức tương tự khác.</i></p>
                    <h4><b>Lưu ý sử dụng Thẻ Thanh Toán Trả Trước Phúc Long</b></h4>
                    <p>1. Thẻ Thanh Toán Trả Trước Phúc Long sẽ KHÔNG ĐƯỢC CẤP LẠI nếu quý khách hàng làm mất thẻ.</p>
                    <p>2. Thẻ Thanh Toán Trả Trước Phúc Long được sử dụng cộng dồn nhiều thẻ, sử dụng hết số dư thẻ trước và tiếp tục sử dụng qua thẻ tiếp theo. Để kiểm tra số dư của Thẻ, quý khách vui lòng liên hệ cửa hàng.</p>
                    <p>3. HSD Thẻ 1 năm kể từ ngày mua thẻ. Nếu sau 1 năm thẻ không sử dụng hết tiền coi như bị hết hiệu lực sử dụng và không được hoàn trả số tiền dư. </p>
                    <p>4. Thẻ Thanh Toán Trả Trước Phúc Long KHÔNG có chức năng nạp lại tiền nếu sử dụng hết tiền trong thẻ.</p>
                    <p>5. Thẻ Thanh Toán Trả Trước Phúc Long KHÔNG có tính năng rút tiền, hoàn trả tiền thừa hoặc quy đổi thành tiền mặt, voucher hay các hình thức tương tự.</p>
                    <p>6. Thẻ Thanh Toán Trả Trước Phúc Long KHÔNG ÁP DỤNG cho đối tác của Phúc Long đang hưởng chính sách chiết khấu, đối tác Delivery, khách mua sỉ ưu đãi chiết khấu, mua số lượng lớn…</p>
                    <p>7. Thẻ thanh toán trả trước Phúc Long KHÔNG ÁP DỤNG ĐỒNG THỜI với tất cả các chương trình khuyến mãi khác (nếu có) bao gồm: ưu đãi giảm giá thẻ Thành viên VIP, thẻ thành viên Diamond hoặc tích điểm, Voucher Phúc Long, Voucher Esteem Gift, Voucher Sodexo Meal, Chương trình Samsung, Chương trình Got It, Chương trình Grab, Chương trình đổi điểm VinID, chương trình SamsungPay… và các chương trình khuyến mãi khác tương tự.</p>
                    <h4><b>Bảo mật Thẻ Thanh Toán Trả Trước Phúc Long</b></h4>
                    <p>Vui lòng bảo quản và sử dụng Thẻ Thanh Toán Trả Trước Phúc Long như voucher, tiền mặt hoặc thẻ tín dụng, thẻ ATM của bạn. Mọi khiếu nại liên quan đến việc mất tiền hoặc thất lạc thẻ chúng tôi KHÔNG CHỊU TRÁCH NHIỆM giải quyết.</p>
                    <h4><b>Khiếu nại Thẻ Thanh Toán Trả Trước Phúc Long</b></h4>
                    <p>Bạn có thể khiếu nại Thẻ Thanh Toán Trả Trước Phúc Long bằng cách gọi điện thoại tới Trung tâm Chăm sóc Khách hàng của Phúc Long tại số (+84 28) 6263 0377 – 6263 0378 (ext. 604) trong giờ hành chính từ 8h-17h45 thứ 2 - Chủ nhật (trừ các dịp lễ - Tết) trong các trường hợp sau: thẻ không có tiền, sai sót số tiền trong thẻ, thẻ lỗi, thẻ hư không thể sử dụng... Chúng tôi không giải quyết mọi vấn đề liên quan đến việc thất lạc hoặc làm mất thẻ.</p>
                    <p><b>Quy trình xử lý khiếu nại tài khoản thẻ sai sót tiền:</b></p>
                    <p>1. Gọi điện thoại tới Trung tâm Chăm sóc Khách hàng của Phúc Long tại số 1900 234 518 (ext. 9100/ 9102).</p>
                    <p>2. Khai báo mã số thẻ.</p>
                    <p>3. Chờ phản hồi trong vòng 48 giờ làm việc.</p>
                    <p><b>Quy trình xử lý khiếu nại thẻ lỗi hoặc thẻ hư:</b></p>
                    <p>1. Liên hệ cửa hàng gần nhất.</p>
                    <p>2. Cửa hàng thông báo số tiền dư trong thẻ tại thời điểm đổi thẻ.</p>
                    <p>3. Khách hàng gởi lại thẻ lỗi cho cửa hàng và ký vào biên bản đổi thẻ.</p>
                    <p>4. Cửa hàng hủy thẻ lỗi ngay tại chỗ.</p>
                    <p>5. Khách hàng được thông báo quay lại cửa hàng nhận thẻ mới trong vòng 7 ngày làm việc.</p>
                    <p><i>Lưu ý:</i></p>
                    <p><i>Khách hàng không cần thanh toán bất kỳ chi phí đổi thẻ nào nếu thẻ lỗi hoặc hư.</i></p>
                    <h4><b>Quy định khác</b></h4>
                    <p>Phúc Long có thể giới thiệu các chương trình khuyến mại liên quan đến chương trình Thẻ Thanh Toán Trả Trước Phúc Long. Theo đó, các Điều khoản & Điều kiện Sử dụng này có thể được thay đổi để áp dụng cho các chương trình đó.</p>
                    <p>Chương Trình Thẻ Thanh Toán Trả Trước Phúc Long được thực hiện trong khoảng thời gian như đã thông báo với cơ quan Nhà nước có thẩm quyền và được công bố tại các cửa hàng Phúc Long tại Việt Nam.</p>
                    <p>Trừ trường hợp pháp luật có quy định khác, Phúc Long sẽ không chấp nhận hoặc thực hiện bất cứ sự đổi hoặc hoàn trả nào đối với hàng hoá, dịch vụ đã mua tại các cửa hàng Phúc Long thông qua Thẻ Thanh Toán Trả Trước Phúc Long. Trong trường hợp phải hoàn trả, theo quyết định chỉ riêng của Phúc Long, Phúc Long bảo lưu quyền trừ số Điểm đã được tích lũy, kể cả Điểm Khuyến Mại, ưu đãi hoặc các điểm, tiền cộng thêm nếu có, tương ứng với giá trị mua của hàng hóa dịch vụ được hoàn trả mà không cần thông qua sự đồng ý của bạn.</p>
                    <p>Phúc Long bảo lưu quyền đình chỉ bất cứ Thẻ Thanh Toán Trả Trước Phúc Long và/hoặc chấm dứt tài khoản của bạn và/hoặc sự tham gia của bạn vào chương trình Thẻ Thanh Toán Trả Trước Phúc Long nếu theo quyết định chỉ riêng của Phúc Long mà không cần thông báo đến bạn nếu Phúc Long xác định rằng bạn đã vi phạm Điều khoản & Điều kiện sử dụng này, hoặc việc sử dụng tài khoản của bạn là trái phép, lừa đảo, gian lận, trục lợi, gây hại đến tình hình kinh doanh hoặc trái pháp luật. Theo quyết định chỉ riêng của Phúc Long, Phúc Long có thể đình chỉ, hủy bỏ hoặc kết hợp các tài khoản thể hiện như là bản sao của nhau. Trong trường hợp sự tham gia của bạn vào chương trình Thẻ Thanh Toán Trả Trước Phúc Long bị chấm dứt, thì tiền của bạn sẽ không được hoàn lại.</p>
                    <p>Phúc Long bảo lưu quyền chấm dứt, ngừng hoặc hủy bỏ chương trình Thẻ Thành viên Phúc Long bất cứ lúc nào và theo quyết định chỉ riêng của Phúc Long mà không cần thông báo cho bạn.</p>
                    <p>Tất cả các khiếu nại hoặc tranh chấp phát sinh từ hoặc liên quan đến các Điều khoản & Điều kiện Sử dụng hoặc chương trình Thẻ Thanh Toán Trả Trước Phúc Long sẽ được giải quyết theo pháp luật được áp dụng tại Việt Nam.</p>
                    <p>Trước Phúc Long sẽ được giải quyết theo pháp luật được áp dụng tại Việt Nam. Nếu bạn có bất cứ thắc mắc liên quan đến chương trình Thẻ Thanh Toán Trả Trước Phúc Long, xin vui lòng liên hệ tới Công ty TNHH TM SX Phúc Long, bằng cách phản hồi trực tiếp trên website chính thức của Phúc Long tại http://order.phuclong.com.vn hoặc số điện thoại 1900 234 518 (ext. 9100/ 9102) trong giờ hành chính từ 8h-17h45 thứ 2 - Chủ nhật (trừ các dịp lễ - Tết).</p>
                </div>
            </main>
        </div>
    </main>
    <!--End Member-->
    
    <!--Start Footer-->
    <?php include '../includes/footer.php'; ?>
    <!--End Footer-->

    <script>
        const faqItems = document.querySelectorAll('.faq-item');
        faqItems.forEach(item => {
            item.addEventListener('click', () => {
                item.classList.toggle('active');
            });
        });

        const menuItems = document.querySelectorAll('.sidebar-menu a');
        const contents = document.querySelectorAll('.content');

        menuItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault(); 
                contents.forEach(content => content.classList.remove('active'));
                const targetId = item.classList[0];
                document.getElementById(targetId).classList.add('active');
            });
        });
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
</body>
</html>
