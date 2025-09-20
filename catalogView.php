<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="row">
        <div class="col-lg-12 for_ipadpro" title="Aneroid BP Apparatus ABP-1000E">
            <h1 class="catalog_heading">Microbial Air Sampler LDO-10</h1>
        </div>

        <div class="col-lg-2"></div>

        <div class="col-lg-8 for_ipadpro">
            <div class="text-center">
                <button class="btn download_btn" onclick="ExportPdf()" title="Download Aneroid BP Apparatus ABP-1000E">
                    <i class="fa fa-download" aria-hidden="true"></i> Download
                </button>
            </div>

            <div class="catalog_body" id="myCanvas">
                <!-- Body 1 -->
                <div class="body1_part1">
                    <div class="row catalog_cover">
                        <div class="col-lg-12 text-end" style="height: 20%;">
    <img src="assets/images/logo1.png" class="catalog_logo" alt="Thermo Equipment Logo" title="Manufacturer of Medical Equipment">
</div>

                        <div class="col-lg-12 text-center" style="height: 45%;">
                            <a href="#" title="Aneroid BP Apparatus ABP-1000E">
                                <img src="assets/images/image2.jpg" class="catalog_img" alt="Aneroid BP Apparatus ABP-1000E">
                            </a>
                        </div>
                        <div class="col-lg-12" style="height: 35%;">
                            <div class="row">
                                <div class="col-lg-10 col-12">
                                   <a href="#" title="Aneroid BP Apparatus ABP-1000E">
  <h2 class="catalog_head" style="text-decoration: none;">Microbial Air Sampler LDO-10</h2>
</a>

                                </div>
                                <div class="col-lg-2 col-6"></div>
                                <p class="catalog_contact">
                                    <a href="#" target="_blank">www.safenics.com</a> |
                                    <a href="#" target="_blank">info@safenics.com</a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Body 2 -->
                <div class="body2">
                    <div class="body_center">
                        <h3 class="catalog_subhead">Overview</h3>
                        <p class="catalog_text" style="text-align: justify;">
                            We serve a diverse range of healthcare providers worldwide, offering solutions that enhance patient care and improve clinical outcomes. Our mission is to deliver exceptional customer satisfaction through expert product guidance and flexible pricing structures tailored to your goals and budget.
                        </p>

                        <h4 class="catalog_subhead">Specifications:</h4>
                        <table class="text-center w-100 mt-3 table table-bordered">
                            <tbody>
                                <tr>
                                    <td>Measurement Range</td>
                                    <td>0 to 300 mmHg</td>
                                </tr>
                                <tr>
                                    <td>Precision</td>
                                    <td>±3mmHg</td>
                                </tr>
                                <tr>
                                    <td>Scale Graduation</td>
                                    <td>2 mm</td>
                                </tr>
                                <tr>
                                    <td>Coil Tube Length</td>
                                    <td>1.5 m</td>
                                </tr>
                                <tr>
                                    <td>Adult Cuff</td>
                                    <td>500×140 mm</td>
                                </tr>
                                <tr>
                                    <td>Square Shaped Dial Diameter</td>
                                    <td>15×15 cm</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Body 3 -->
                <div class="body3">
                    <div class="body_center">
                        <h6 class="catalog_subhead" id="features">Features</h6>
                        <p class="catalog_text" style="text-align: justify;">✓ Mercury-free design</p>
                        <p class="catalog_text" style="text-align: justify;">✓ Accurate systolic and diastolic readings</p>
                        <p class="catalog_text" style="text-align: justify;">✓ Large manometer display</p>
                        <p class="catalog_text" style="text-align: justify;">✓ Smooth nylon cuff</p>
                        <p class="catalog_text" style="text-align: justify;">✓ Easy grip latex bulb</p>
                        <p class="catalog_text" style="text-align: justify;">✓ Deflation valve for air release</p>

                        <h6 class="catalog_subhead" id="optional_accessories">Optional Accessories</h6>
                        <p class="catalog_text" style="text-align: justify;">✓ Cuff for Neonatal (260×75mm)</p>
                        <p class="catalog_text" style="text-align: justify;">✓ Cuff for Child (345×105mm)</p>
                        <p class="catalog_text" style="text-align: justify;">✓ Cuff for Large Adult (630×180mm)</p>

                        <h6 class="catalog_subhead" id="applications">Applications</h6>
                        <p class="catalog_text" style="text-align: justify;">
                            ✓ The Aneroid BP apparatus is ideal for accurately monitoring blood pressure in clinical and home settings. Its user-friendly design ensures precise and easy readings for effective health management.
                        </p>

                        <div class="text-center">
                            <img src="assets/images/logo1.png" class="catalog_footerlog" alt="Ovens Footer Logo">
                            <ul class="mobile_bottom">
                                <li>The Cosby Kansas City MO 64105, USA</li>
                                <li>Email: <a href="mailto:info@safenics.com">info@safenics.com</a> | Website: <a href="https://www.ovens.com" target="_blank">www.safenics.com</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-2"></div>
    </div>
</div>

<!-- Scripts -->
<script>
    kendo.pdf.defineFont({
        "DejaVu Sans": "https://kendo.cdn.telerik.com/2021.3.1207/styles/fonts/DejaVu/DejaVuSans.ttf",
        "DejaVu Sans|Bold": "https://kendo.cdn.telerik.com/2021.3.1207/styles/fonts/DejaVu/DejaVuSans-Bold.ttf",
        "DejaVu Sans|Bold|Italic": "https://kendo.cdn.telerik.com/2021.3.1207/styles/fonts/DejaVu/DejaVuSans-Oblique.ttf",
        "DejaVu Sans|Italic": "https://kendo.cdn.telerik.com/2021.3.1207/styles/fonts/DejaVu/DejaVuSans-Oblique.ttf",
        "WebComponentsIcons": "https://kendo.cdn.telerik.com/2021.3.1207/styles/fonts/glyphs/WebComponentsIcons.ttf"
    });

    function ExportPdf() {
        kendo.drawing.drawDOM("#myCanvas", {
            forcePageBreak: ".page-break",
            paperSize: "A4",
            keepTogether: ".prevent-split"
        }).then(function(group) {
            kendo.drawing.pdf.saveAs(group, "Aneroid-BP-Apparatus-ABP-1000E.pdf");
        });
    }

    jQuery(document).ready(function() {
        jQuery('table').each(function() {
            if (!jQuery(this).hasClass('table-bordered')) {
                jQuery(this).addClass('table table-bordered');
            }
        });
    });
</script>

<?php include 'footer.php'; ?>
