<template>
  <div class="section-heading"><h2>Our Activities</h2></div>


  <ul class="nav nav-tabs justify-content-center" id="pills-tab" role="tablist">
    <li class="nav-item" role="presentation"><button class="nav-link active" id="pills-1-tab" data-bs-toggle="pill" data-bs-target="#pills-1" type="button" role="tab" aria-selected="true">Music</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" id="pills-2-tab" data-bs-toggle="pill" data-bs-target="#pills-2" type="button" role="tab" aria-selected="false">Spanish</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" id="pills-3-tab" data-bs-toggle="pill" data-bs-target="#pills-3" type="button" role="tab" aria-selected="false">Lunch</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" id="pills-4-tab" data-bs-toggle="pill" data-bs-target="#pills-4" type="button" role="tab" aria-selected="false">Swimming</button></li>
    <li class="nav-item" role="presentation"><button class="nav-link" id="pills-5-tab" data-bs-toggle="pill" data-bs-target="#pills-5" type="button" role="tab" aria-selected="false">Playground</button></li>
  </ul>


  <div class="tab-content color_block" id="pills-tabContent">
    <div class="tab-pane show active" id="pills-1" role="tabpanel" aria-labelledby="pills-1-tab">
      <div class="row g-lg-5 align-items-center">
        <div class="col-lg-5"><img src="/img/activity1.jpg" alt="" class="img-fluid rounded-circle" /></div>
        <div class="col-lg-7">
          <h3>Music Classes</h3>
          <div class="accordion" id="accordion1">
            <div class="accordion-item">
              <h4 class="accordion-header" id="headingOne"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">Activity Description</button></h4>
              <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordion1"><div class="accordion-body"><p>Vivamus finibus lorem diam...</p><p>Fusce at nibh lacinia orci dictum euismod. Praesent vel nisl in quam commodo tristique.</p></div></div>
            </div>
            <div class="accordion-item">
              <h4 class="accordion-header" id="headingTwo"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">Age Group</button></h4>
              <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordion1"><div class="accordion-body"><p>Vivamus finibus lorem diam...</p><p>Fusce at nibh lacinia orci dictum euismod.</p></div></div>
            </div>
            <div class="accordion-item">
              <h4 class="accordion-header" id="headingThree"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">Timetable</button></h4>
              <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordion1"><div class="accordion-body"><p>Vivamus finibus lorem diam...</p><p>Fusce at nibh lacinia orci dictum euismod.</p></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <!-- Duplicate the structure for tabs 2-5 with their images/texts from original markup -->
    <div class="tab-pane" id="pills-2" role="tabpanel" aria-labelledby="pills-2-tab">
      <div class="row g-lg-5 align-items-center">
        <div class="col-lg-5"><img src="/img/activity2.jpg" alt="" class="img-fluid rounded-circle" /></div>
        <div class="col-lg-7">
          <h3>Spanish Classes</h3>
          <div class="accordion" id="accordion2">
            <div class="accordion-item">
              <h4 class="accordion-header" id="headingOne2"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne2" aria-expanded="true" aria-controls="collapseOne2">Activity Description</button></h4>
              <div id="collapseOne2" class="accordion-collapse collapse show" aria-labelledby="headingOne2" data-bs-parent="#accordion2"><div class="accordion-body"><p>Vivamus finibus lorem diam...</p><p>Fusce at nibh lacinia orci dictum euismod.</p></div></div>
            </div>
            <div class="accordion-item">
              <h4 class="accordion-header" id="headingTwo2"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo2" aria-expanded="false" aria-controls="collapseTwo2">Age Group</button></h4>
              <div id="collapseTwo2" class="accordion-collapse collapse" aria-labelledby="headingTwo2" data-bs-parent="#accordion2"><div class="accordion-body"><p>Vivamus finibus lorem diam...</p><p>Fusce at nibh lacinia orci dictum euismod.</p></div></div>
            </div>
            <div class="accordion-item">
              <h4 class="accordion-header" id="headingThree2"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree2" aria-expanded="false" aria-controls="collapseThree2">Timetable</button></h4>
              <div id="collapseThree2" class="accordion-collapse collapse" aria-labelledby="headingThree2" data-bs-parent="#accordion2"><div class="accordion-body"><p>Vivamus finibus lorem diam...</p><p>Fusce at nibh lacinia orci dictum euismod.</p></div></div>
            </div>
          </div>
        </div>
      </div>
    </div>


    <div class="tab-pane" id="pills-3" role="tabpanel" aria-labelledby="pills-3-tab">
      <div class="row g-lg-5 align-items-center">
        <div class="col-lg-5"><img src="/img/activity3.jpg" alt="" class="img-fluid rounded-circle" /></div>
        <div class="col-lg-7"><h3>Our Lunch</h3><div class="accordion" id="accordion3"> <!-- ... keep original inner HTML ... -->
          <div class="accordion-item"><h4 class="accordion-header" id="headingOne3"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne3" aria-expanded="true" aria-controls="collapseOne3">Activity Description</button></h4><div id="collapseOne3" class="accordion-collapse collapse show" aria-labelledby="headingOne3" data-bs-parent="#accordion3"><div class="accordion-body"><p>Vivamus finibus lorem diam...</p><p>Fusce at nibh lacinia orci dictum euismod.</p></div></div></div>
          <div class="accordion-item"><h4 class="accordion-header" id="headingTwo3"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo3" aria-expanded="false" aria-controls="collapseTwo3">Age Group</button></h4><div id="collapseTwo3" class="accordion-collapse collapse" aria-labelledby="headingTwo3" data-bs-parent="#accordion3"><div class="accordion-body"><p>Vivamus finibus lorem diam...</p><p>Fusce at nibh lacinia orci dictum euismod.</p></div></div></div>
          <div class="accordion-item"><h4 class="accordion-header" id="headingThree3"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree3" aria-expanded="false" aria-controls="collapseThree3">Timetable</button></h4><div id="collapseThree3" class="accordion-collapse collapse" aria-labelledby="headingThree3" data-bs-parent="#accordion3"><div class="accordion-body"><p>Vivamus finibus lorem diam...</p><p>Fusce at nibh lacinia orci dictum euismod.</p></div></div></div>
        </div></div>
      </div>
    </div>


    <div class="tab-pane" id="pills-4" role="tabpanel" aria-labelledby="pills-4-tab">
      <div class="row g-lg-5 align-items-center">
        <div class="col-lg-5"><img src="/img/activity4.jpg" alt="" class="img-fluid rounded-circle" /></div>
        <div class="col-lg-7"><h3>Swimming Classes</h3><!-- accordion4 (same pattern) --></div>
      </div>
    </div>


    <div class="tab-pane" id="pills-5" role="tabpanel" aria-labelledby="pills-5-tab">
      <div class="row g-lg-5 align-items-center">
        <div class="col-lg-5"><img src="/img/activity5.jpg" alt="" class="img-fluid rounded-circle" /></div>
        <div class="col-lg-7"><h3>Our Playground</h3><!-- accordion5 (same pattern) --></div>
      </div>
    </div>
  </div>
</template>
<script setup></script>