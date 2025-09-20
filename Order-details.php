<?php include 'header.php'; ?>
  <div class="container">
    <div class="row heading-row text-center">
  <div class="col-12">
    <h5>Order Details</h5>
  </div>
  <div class="col-12 text-end">
    <select class="form-select w-auto d-inline-block">
      <option selected>Today</option>
      <option>Yesterday</option>
      <option>This Week</option>
    </select>
  </div>
</div>


    <div class="row">
      <div class="col-12">
        <table class="table table-bordered ttl">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Order Name</th>
              <th>Customer Name</th>
              <th>Location</th>
              <th>Date</th>
              <th>Amount</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>#666234</td>
              <td>Microbial Air Sampler</td>
              <td>Anamakil olith</td>
              <td>11cruch road London</td>
              <td>12-10-2022</td>
              <td>$120.50</td>
              <td><span class="status delivered">Delivered</span></td>
            </tr>
            <tr>
              <td>#666235</td>
              <td>Electrophoresis</td>
              <td>Robinson krush</td>
              <td>33 The Green London</td>
              <td>13-10-2022</td>
              <td>$160.30</td>
              <td><span class="status delivered">Delivered</span></td>
            </tr>
            <tr>
              <td>#666236</td>
              <td>Ozone Generator</td>
              <td>John Smith</td>
              <td>57 John road London</td>
              <td>15-10-2022</td>
              <td>$120.50</td>
              <td><span class="status pending">Pending</span></td>
            </tr>
            <tr>
              <td>#666237</td>
              <td>Laser Counter</td>
              <td>John Rabin</td>
              <td>11 Cruch road London</td>
              <td>16-10-2022</td>
              <td>$50.50</td>
              <td><span class="status pending">Pending</span></td>
            </tr>
            <tr>
              <td>#666238</td>
              <td>Particle counter</td>
              <td>Andar smith</td>
              <td>33 The Green London</td>
              <td>18-10-2022</td>
              <td>$200.90</td>
              <td><span class="status delivered">Delivered</span></td>
            </tr>
            <tr>
              <td>#666239</td>
              <td>Ultra Sonic Cleaner</td>
              <td>Harison</td>
              <td>57 John road London</td>
              <td>19-10-2022</td>
              <td>$120.50</td>
              <td><span class="status delivered">Delivered</span></td>
            </tr>

          </tbody>
        </table>
      </div>
    </div>
  </div>
  <?php include 'footer.php'; ?>

