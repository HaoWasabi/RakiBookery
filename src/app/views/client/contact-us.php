<!-- $title = "Liên hệ - RakiBookery"; -->

<!-- Contact Banner -->
<section class="contact-banner py-3 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="contact-banner-content text-center">
                    <h1 class="contact-title mb-4">Liên hệ với chúng tôi</h1>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Information -->
<section class="contact-info py-3">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center" data-aos="fade-up">
                <h2 class="section-title">Chúng tôi luôn sẵn sàng hỗ trợ bạn</h2>
                <div class="separator mx-auto"></div>
                <p class="lead mt-4">Hãy liên hệ với chúng tôi nếu bạn có bất kỳ câu hỏi hoặc thắc mắc nào. Đội ngũ hỗ
                    trợ khách hàng của RakiBookery luôn sẵn sàng hỗ trợ bạn.</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-info-card text-center p-4 bg-white rounded shadow h-100">
                    <div class="contact-icon mb-3">
                        <i class="fas fa-map-marker-alt fa-3x text-danger"></i>
                    </div>
                    <h3>Địa chỉ</h3>
                    <p>RakiBookery Bookstore<br>273 Đ. An Dương Vương, Phường 2, Quận 5<br>TP. Hồ Chí Minh, Việt Nam
                    </p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-info-card text-center p-4 bg-white rounded shadow h-100">
                    <div class="contact-icon mb-3">
                        <i class="fas fa-phone-alt fa-3x text-danger"></i>
                    </div>
                    <h3>Điện thoại</h3>
                    <p>Hotline: (+84) 0123456789<br>Hỗ trợ khách hàng: (+84) 0987654321<br>Fax: (+84) 028 1234 5678</p>
                </div>
            </div>
            <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                <div class="contact-info-card text-center p-4 bg-white rounded shadow h-100">
                    <div class="contact-icon mb-3">
                        <i class="fas fa-envelope fa-3x text-danger"></i>
                    </div>
                    <h3>Email</h3>
                    <p>Hỗ trợ khách hàng: support@rakibookery.com<br>Kinh doanh: sales@rakibookery.com<br>Nhân sự:
                        hr@rakibookery.com</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form and Map -->
<section class="contact-form-map py-3 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <div class="contact-form-wrapper bg-white p-4 p-md-5 rounded shadow">
                    <h3 class="mb-4 text-center">Gửi tin nhắn cho chúng tôi</h3>
                    <div class="separator mx-auto mb-4"></div>
                    <form id="contactForm"
                          class="contact-form"
                          action="/api/contact"
                          method="post">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="name" class="form-label">Họ và tên <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                           maxlength="120" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="form-group">
                                    <label for="email" class="form-label">Email <span
                                            class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email"
                                           maxlength="254" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-group">
                                <label for="phone" class="form-label">Số điện thoại</label>
                                <input type="tel" class="form-control" id="phone" name="phone"
                                       maxlength="40">
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-group">
                                <label for="subject" class="form-label">Tiêu đề <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="subject" name="subject"
                                       maxlength="150" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <div class="form-group">
                                <label for="message" class="form-label">Nội dung <span
                                        class="text-danger">*</span></label>
                                <textarea class="form-control" id="message" name="message" rows="5"
                                          maxlength="3000" required></textarea>
                            </div>
                        </div>
                        <div id="contactFormFeedback"
                             class="alert d-none"
                             role="status"
                             aria-live="polite"></div>
                        <div class="text-center">
                            <button type="submit"
                                    class="btn btn-danger btn-lg px-5"
                                    id="contactSubmitButton">
                                <span class="spinner-border spinner-border-sm me-2 d-none"
                                      id="contactSubmitSpinner"
                                      role="status"
                                      aria-hidden="true"></span>
                                <i class="fas fa-paper-plane me-2" id="contactSubmitIcon"></i>
                                Gửi tin nhắn
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="contact-map-wrapper bg-white p-4 rounded shadow h-100">
                    <h3 class="mb-4 text-center">Vị trí của chúng tôi</h3>
                    <div class="separator mx-auto mb-4"></div>
                    <div class="contact-map rounded overflow-hidden">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2233.1123318087766!2d106.68347126864462!3d10.760180546047135!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752f1b7c3ed289%3A0xa06651894598e488!2zVHLGsOG7nW5nIMSQ4bqhaSBo4buNYyBTw6BpIEfDsm4!5e0!3m2!1svi!2s!4v1744631010735!5m2!1svi!2s"
                            width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
(() => {
    const form = document.getElementById('contactForm');
    if (!form) return;

    const button = document.getElementById('contactSubmitButton');
    const spinner = document.getElementById('contactSubmitSpinner');
    const icon = document.getElementById('contactSubmitIcon');
    const feedback = document.getElementById('contactFormFeedback');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        button.disabled = true;
        spinner.classList.remove('d-none');
        icon.classList.add('d-none');
        feedback.classList.add('d-none');

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                credentials: 'same-origin',
                headers: {Accept: 'application/json'}
            });
            const result = await response.json();

            if (!response.ok || !result.success) {
                feedback.className = 'alert alert-danger';
                feedback.textContent =
                    result.message || 'Chưa gửi được tin nhắn. Vui lòng thử lại.';
            } else {
                form.reset();
                feedback.className = 'alert alert-success';
                feedback.textContent = result.message;
            }
        } catch (error) {
            feedback.className = 'alert alert-danger';
            feedback.textContent =
                'Không thể kết nối để gửi tin nhắn. Vui lòng thử lại sau.';
        } finally {
            button.disabled = false;
            spinner.classList.add('d-none');
            icon.classList.remove('d-none');
        }
    });
})();
</script>

<!-- Working Hours -->
<section class="working-hours py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="fade-up">
                <h2 class="section-title">Giờ làm việc</h2>
                <div class="separator mx-auto"></div>
                <p class="lead mt-4">Chúng tôi luôn sẵn sàng phục vụ bạn trong các khung giờ sau:</p>
            </div>
        </div>
        <div class="row justify-content-center mt-4">
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                <div class="working-hours-table bg-white p-4 rounded shadow">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <tbody>
                                <tr>
                                    <td class="py-3"><strong><i class="fas fa-clock me-2 text-danger"></i> Thứ Hai - Thứ
                                            Sáu:</strong></td>
                                    <td class="text-end py-3">8:00 - 20:00</td>
                                </tr>
                                <tr>
                                    <td class="py-3"><strong><i class="fas fa-clock me-2 text-danger"></i> Thứ
                                            Bảy:</strong></td>
                                    <td class="text-end py-3">9:00 - 18:00</td>
                                </tr>
                                <tr>
                                    <td class="py-3"><strong><i class="fas fa-clock me-2 text-danger"></i> Chủ
                                            Nhật:</strong></td>
                                    <td class="text-end py-3">10:00 - 17:00</td>
                                </tr>
                                <tr>
                                    <td class="py-3"><strong><i class="fas fa-exclamation-circle me-2 text-danger"></i>
                                            Ngày Lễ:</strong></td>
                                    <td class="text-end py-3">Vui lòng liên hệ trước</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section py-4 bg-light">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center" data-aos="fade-up">
                <h2 class="section-title">Câu hỏi thường gặp</h2>
                <div class="separator mx-auto"></div>
                <p class="lead mt-4">Những câu hỏi khách hàng thường hỏi về dịch vụ của chúng tôi</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                <div class="accordion accordion-flush" id="faqAccordion">
                    <div class="accordion-item bg-white mb-3 rounded shadow">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button rounded" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                <i class="fas fa-shipping-fast me-2 text-danger"></i> Thời gian giao hàng là bao lâu?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Thời gian giao hàng của chúng tôi phụ thuộc vào khu vực của bạn. Đối với nội thành
                                TP.HCM, thời gian giao hàng thường từ 1-2 ngày làm việc. Đối với các tỉnh
                                thành khác, thời gian giao hàng có thể từ 3-5 ngày làm việc. Chúng tôi luôn cố gắng để
                                đơn hàng đến tay bạn sớm nhất có thể.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-white mb-3 rounded shadow">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                <i class="fas fa-exchange-alt me-2 text-danger"></i> Làm thế nào để đổi/trả sách nếu có
                                vấn đề?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Chúng tôi có chính sách đổi/trả trong vòng 7 ngày kể từ ngày nhận hàng. Nếu sách của bạn
                                bị lỗi sản xuất, sai sách, hoặc bị hư hỏng trong quá trình vận chuyển, vui lòng liên hệ
                                với đội ngũ hỗ trợ khách hàng của chúng tôi qua email support@rakibookery.com hoặc
                                hotline (+84) 0123456789 để được hướng dẫn thủ tục đổi/trả.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-white mb-3 rounded shadow">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                <i class="fas fa-store me-2 text-danger"></i> RakiBookery có cửa hàng trực tiếp không?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Hiện tại, RakiBookery có một cửa hàng trực tiếp tại TP.HCM.
                                Bạn có thể ghé thăm cửa hàng của chúng tôi tại địa chỉ: 273 Đ. An Dương Vương, Phường 2,
                                Quận 5. Chúng tôi đang có kế hoạch mở rộng hệ thống cửa hàng ở nhiều tỉnh thành khác
                                trong thời gian tới.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item bg-white mb-3 rounded shadow">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed rounded" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                <i class="fas fa-credit-card me-2 text-danger"></i> Có phương thức thanh toán nào ngoài
                                thanh toán khi nhận hàng (COD)?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Ngoài thanh toán khi nhận hàng (COD), RakiBookery còn hỗ trợ các phương thức thanh toán
                                sau: Thẻ tín dụng/ghi nợ (Visa, MasterCard, JCB), Chuyển khoản ngân hàng, Ví điện tử
                                Paypal, và Thanh toán qua các ứng dụng ngân hàng. Chúng tôi luôn cập
                                nhật thêm các phương thức thanh toán mới để thuận tiện cho khách hàng.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
