<?php include 'header.php'; ?>
<div class="container">
    <div class="product-section">
        <div class="-imagproductes">
            <div class="main-image">
                <img src="assets/images/image2.jpg" alt="Canvas Sneaker - Black" class="sneaker-img">
            </div>
            <div class="thumbnail-images">
                <div class="thumbnail active" data-img="assets/images/image2.jpg">
                    <img src="assets/images/image2.jpg" alt="Main">
                </div>
                <div class="thumbnail" data-img="assets/images/image3.webp">
                    <img src="assets/images/image3.webp" alt="Side">
                </div>
                <div class="thumbnail" data-img="assets/images/image4.webp">
                    <img src="assets/images/image4.webp" alt="Back">
                </div>
                <div class="thumbnail" data-img="assets/images/image5.webp">
                    <img src="assets/images/image5.webp" alt="Detail">
                </div>
            </div>
        </div>
        <div class="product-info">
            <h1 class="product-ttl">Thermo Shakers Dry Bath LDO-10</h1>
            <hr>
            <p class="product-description">
                Thermo Shakers Dry Bath LDO-10 comes with microprocessor controlled PID system for temperature
                controlling and
                automatic adjustment of temperature values. The main body construction & its mounted meter & materials
                are designed by keeping in mind air & temperature values inside the box. Aging oven is used to
                determine change in properties of PVC plastic material & rubber material at a particular temperature
                in Plastic & rubber industry.
            </p>
            <hr>
            <div class="buttons-container">
                <button class="add-to-cart active" onclick="toggleButtons('add-to-cart')">
                    GET QUOTE
                </button>
                <button class="view-catalog" onclick="toggleButtons('view-catalog')">
                    VIEW CATALOG
                </button>
            </div>
            <hr>

            <p class="specifi">specification</p>
            <div class="buttons-container">
                <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog"
                    aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Request Quote Form</h5>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <input type="text" class="form-control input1" placeholder="Name">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <input type="text" class="form-control input2" placeholder="Email">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <input type="text" class="form-control input1" placeholder="Company Name">
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <input type="text" class="form-control input2" value="LDO">
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary button2"
                                    data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary submit-btn">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content" id="pills-tabContent">
                <div class="tab-pane fade show active" id="specifications" role="tabpanel"
                    aria-labelledby="specifications-tab">
                    <div class="tbl">
                        <table class="table spec">
                            <tbody>
                                <tr>
                                    <th>Chamber Volume</th>
                                    <td>30L</td>
                                </tr>
                                <tr>
                                    <th>Number of shelves</th>
                                    <td>2</td>
                                </tr>
                                <tr>
                                    <th>Display Resolution</th>
                                    <td> 0.1°C</td>
                                </tr>
                                <tr>
                                    <th>Temperature Range</th>
                                    <td>RT + 10 to 200°C / RT + 10 to 250°C</td>
                                </tr>
                                <tr>
                                    <th>Tempetrature Stability</th>
                                    <td>±1°C</td>
                                </tr>
                                <tr>
                                    <th>Ambient Temperature</th>
                                    <td>5 to 40°C</td>
                                </tr>
                                <tr>
                                    <th>Timing Range</th>
                                    <td>1 to 9999 min</td>
                                </tr>
                                <tr>
                                    <th>Interior Dimension(WxDxH)</th>
                                    <td>340x320x320 mm</td>
                                </tr>
                                <tr>
                                    <th>Exterior Dimension(WxDxH)</th>
                                    <td>640x440x490 mm</td>
                                </tr>
                                <tr>
                                    <th>Power Consumption</th>
                                    <td>850 W</td>
                                </tr>
                                <tr>
                                    <th>Power</th>
                                    <td>220 V, 50 Hz</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
            <p class="specifi">Features</p>
            <ul class="cata-list">
                <li>Polished stainless-steel chamber</li>
                <li>30L Chamber Volume</li>
                <li>Double layered glass</li>
                <li>Microprocessor based PID controller</li>
                <li>Uniform air temperature distribution</li>
                <li>Forced air convection mode</li>
            </ul>
            <p class="specifi">Application</p>
            <p class="cata">It is used to control the product quality, such as electronic, plastic products, electrical
                appliances, instruments, food, vehicles, metals, chemicals, building materials, aerospace, medical care.
            </p>
        </div>
    </div>

    <div class="row">
        <div class="boxthree">
            <div class="cardthree">
                <div class="card-actions">
                    <a href="#" class="catalog-icon" title="Catalog PDF"><i class="fa-solid fa-file-pdf"></i></a>
                    <a href="#" class="quote-icon" title="Request Quote"><i class="fa-solid fa-file-signature"></i></a>

                </div>
                <div class="imgbox">
                    <a href="#"><img src="assets/images/image1.webp" alt="Image"></a>
                </div>
                <div class="txtbox">
                    <a href="#">Portable ECG Machine PECG-1000A</a>
                    <div class="specs">
                        <div class="spec-box">
                            <label>Drying Area:</label>
                            <span>0.09 ㎡ plus</span>
                        </div>
                        <div class="spec-boxx">
                            <label>Cold Trap Volume:</label>
                            <span>6 Liters</span>
                        </div>
                        <div class="spec-box">
                            <label>Cabinet Type:</label>
                            <span>Upright</span>
                        </div>
                        <div class="price-cart-row">
                            <p class="pricee">$2,476.00</p>
                            <button class="crtbtn"><i class="fa-solid fa-cart-arrow-down"></i><span>Cart</span></button>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <div class="boxthree">
            <div class="cardthree">
                <div class="card-actions">
                    <a href="#" class="catalog-icon" title="Catalog PDF"><i class="fa-solid fa-file-pdf"></i></a>
                    <a href="#" class="quote-icon" title="Request Quote"><i class="fa-solid fa-file-signature"></i></a>

                </div>
                <div class="imgbox">
                    <a href="#"><img src="assets/images/image2.jpg" alt="Image"></a>
                </div>
                <div class="txtbox">
                    <a href="#">Portable ECG Machine PECG-1000A</a>
                    <div class="specs">
                        <div class="spec-box">
                            <label>Drying Area:</label>
                            <span>0.09 ㎡ plus</span>
                        </div>
                        <div class="spec-boxx">
                            <label>Cold Trap Volume:</label>
                            <span>6 Liters</span>
                        </div>
                        <div class="spec-box">
                            <label>Cabinet Type:</label>
                            <span>Upright</span>
                        </div>
                        <div class="price-cart-row">
                            <p class="pricee">$2,476.00</p>
                            <button class="crtbtn"><i class="fa-solid fa-cart-arrow-down"></i><span>Cart</span></button>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <div class="boxthree">
            <div class="cardthree">
                <div class="card-actions">
                    <a href="#" class="catalog-icon" title="Catalog PDF"><i class="fa-solid fa-file-pdf"></i></a>
                    <a href="#" class="quote-icon" title="Request Quote"><i class="fa-solid fa-file-signature"></i></a>

                </div>
                <div class="imgbox">
                    <a href="#"><img src="assets/images/image3.webp" alt="Image"></a>
                </div>
                <div class="txtbox">
                    <a href="#">Portable ECG Machine PECG-1000A</a>
                    <div class="specs">
                        <div class="spec-box">
                            <label>Drying Area:</label>
                            <span>0.09 ㎡ plus</span>
                        </div>
                        <div class="spec-boxx">
                            <label>Cold Trap Volume:</label>
                            <span>6 Liters</span>
                        </div>
                        <div class="spec-box">
                            <label>Cabinet Type:</label>
                            <span>Upright</span>
                        </div>
                        <div class="price-cart-row">
                            <p class="pricee">$2,476.00</p>
                            <button class="crtbtn"><i class="fa-solid fa-cart-arrow-down"></i><span>Cart</span></button>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <div class="boxthree">
            <div class="cardthree">
                <div class="card-actions">
                    <a href="#" class="catalog-icon" title="Catalog PDF"><i class="fa-solid fa-file-pdf"></i></a>
                    <a href="#" class="quote-icon" title="Request Quote"><i class="fa-solid fa-file-signature"></i></a>

                </div>
                <div class="imgbox">
                    <a href="#"><img src="assets/images/image4.webp" alt="Image"></a>
                </div>
                <div class="txtbox">
                    <a href="#">Portable ECG Machine PECG-1000A</a>
                    <div class="specs">
                        <div class="spec-box">
                            <label>Drying Area:</label>
                            <span>0.09 ㎡ plus</span>
                        </div>
                        <div class="spec-boxx">
                            <label>Cold Trap Volume:</label>
                            <span>6 Liters</span>
                        </div>
                        <div class="spec-box">
                            <label>Cabinet Type:</label>
                            <span>Upright</span>
                        </div>
                        <div class="price-cart-row">
                            <p class="pricee">$2,476.00</p>
                            <button class="crtbtn"><i class="fa-solid fa-cart-arrow-down"></i><span>Cart</span></button>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <div class="boxthree">
            <div class="cardthree">
                <div class="card-actions">
                    <a href="#" class="catalog-icon" title="Catalog PDF"><i class="fa-solid fa-file-pdf"></i></a>
                    <a href="#" class="quote-icon" title="Request Quote"><i class="fa-solid fa-file-signature"></i></a>

                </div>
                <div class="imgbox">
                    <a href="#"><img src="assets/images/image5.webp" alt="Image"></a>
                </div>
                <div class="txtbox">
                    <a href="#">Portable ECG Machine PECG-1000A</a>
                    <div class="specs">
                        <div class="spec-box">
                            <label>Drying Area:</label>
                            <span>0.09 ㎡ plus</span>
                        </div>
                        <div class="spec-boxx">
                            <label>Cold Trap Volume:</label>
                            <span>6 Liters</span>
                        </div>
                        <div class="spec-box">
                            <label>Cabinet Type:</label>
                            <span>Upright</span>
                        </div>
                        <div class="price-cart-row">
                            <p class="pricee">$2,476.00</p>
                            <button class="crtbtn"><i class="fa-solid fa-cart-arrow-down"></i><span>Cart</span></button>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <div class="boxthree">
            <div class="cardthree">
                <div class="card-actions">
                    <a href="#" class="catalog-icon" title="Catalog PDF"><i class="fa-solid fa-file-pdf"></i></a>
                    <a href="#" class="quote-icon" title="Request Quote"><i class="fa-solid fa-file-signature"></i></a>

                </div>
                <div class="imgbox">
                    <a href="#"><img src="assets/images/image6.webp" alt="Image"></a>
                </div>
                <div class="txtbox">
                    <a href="#">Portable ECG Machine PECG-1000A</a>
                    <div class="specs">
                        <div class="spec-box">
                            <label>Drying Area:</label>
                            <span>0.09 ㎡ plus</span>
                        </div>
                        <div class="spec-boxx">
                            <label>Cold Trap Volume:</label>
                            <span>6 Liters</span>
                        </div>
                        <div class="spec-box">
                            <label>Cabinet Type:</label>
                            <span>Upright</span>
                        </div>
                        <div class="price-cart-row">
                            <p class="pricee">$2,476.00</p>
                            <button class="crtbtn"><i class="fa-solid fa-cart-arrow-down"></i><span>Cart</span></button>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <div class="boxthree">
            <div class="cardthree">
                <div class="card-actions">
                    <a href="#" class="catalog-icon" title="Catalog PDF"><i class="fa-solid fa-file-pdf"></i></a>
                    <a href="#" class="quote-icon" title="Request Quote"><i class="fa-solid fa-file-signature"></i></a>

                </div>
                <div class="imgbox">
                    <a href="#"><img src="assets/images/image7.webp" alt="Image"></a>
                </div>
                <div class="txtbox">
                    <a href="#">Portable ECG Machine PECG-1000A</a>
                    <div class="specs">
                        <div class="spec-box">
                            <label>Drying Area:</label>
                            <span>0.09 ㎡ plus</span>
                        </div>
                        <div class="spec-boxx">
                            <label>Cold Trap Volume:</label>
                            <span>6 Liters</span>
                        </div>
                        <div class="spec-box">
                            <label>Cabinet Type:</label>
                            <span>Upright</span>
                        </div>
                        <div class="price-cart-row">
                            <p class="pricee">$2,476.00</p>
                            <button class="crtbtn"><i class="fa-solid fa-cart-arrow-down"></i><span>Cart</span></button>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <div class="boxthree">
            <div class="cardthree">
                <div class="card-actions">
                    <a href="#" class="catalog-icon" title="Catalog PDF"><i class="fa-solid fa-file-pdf"></i></a>
                    <a href="#" class="quote-icon" title="Request Quote"><i class="fa-solid fa-file-signature"></i></a>

                </div>
                <div class="imgbox">
                    <a href="#"><img src="assets/images/image8.webp" alt="Image"></a>
                </div>
                <div class="txtbox">
                    <a href="#">Portable ECG Machine PECG-1000A</a>
                    <div class="specs">
                        <div class="spec-box">
                            <label>Drying Area:</label>
                            <span>0.09 ㎡ plus</span>
                        </div>
                        <div class="spec-boxx">
                            <label>Cold Trap Volume:</label>
                            <span>6 Liters</span>
                        </div>
                        <div class="spec-box">
                            <label>Cabinet Type:</label>
                            <span>Upright</span>
                        </div>
                        <div class="price-cart-row">
                            <p class="pricee">$2,476.00</p>
                            <button class="crtbtn"><i class="fa-solid fa-cart-arrow-down"></i><span>Cart</span></button>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Request Quote Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12 mb-3">
                        <input type="text" class="form-control" placeholder="Name">
                    </div>
                    <div class="col-12 mb-3">
                        <input type="email" class="form-control" placeholder="Email">
                    </div>
                    <div class="col-12 mb-3">
                        <input type="text" class="form-control" placeholder="Company Name">
                    </div>
                    <div class="col-12 mb-3">
                        <input type="text" class="form-control" placeholder="Product">
                    </div>
                    <div class="col-12 mb-3">
                        <textarea class="form-control" rows="3" placeholder="Message"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </div>
</div>

<script>
    // Button click logic
    function toggleButtons(buttonType) {
        const quoteBtn = document.querySelector('.add-to-cart');
        const catalogBtn = document.querySelector('.view-catalog');

        // Remove 'active' class from both
        quoteBtn.classList.remove('active');
        catalogBtn.classList.remove('active');

        if (buttonType === 'add-to-cart') {
            quoteBtn.classList.add('active');
            const modal = new bootstrap.Modal(document.getElementById('exampleModal'));
            modal.show();
        } else if (buttonType === 'view-catalog') {
            catalogBtn.classList.add('active');
            window.open('catalogView.php', '_blank');
        }
    }

    // Image thumbnail logic
    const thumbnails = document.querySelectorAll('.thumbnail');
    const mainImage = document.querySelector('.main-image img');

    thumbnails.forEach(thumbnail => {
        thumbnail.addEventListener('click', function () {
            thumbnails.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            const newSrc = this.getAttribute('data-img');
            mainImage.src = newSrc;
        });
    });
</script>


<?php include 'footer.php'; ?>