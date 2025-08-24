<!-- Modal Crear -->
<div class="modal fade" id="createModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <form id="createForm" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Nuevo Registro</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <!-- Home -->
            <div class="col-md-6 mb-3">
              <label>Home Image 1</label>
              <input type="file" name="home_image_1" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
              <label>Home Heading Text</label>
              <input type="text" name="home_heading_text" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
              <label>Home Paragraph Text</label>
              <textarea name="home_paragraph_text" class="form-control"></textarea>
            </div>

            <!-- Services -->
            <div class="col-md-6 mb-3">
              <label>Services Heading Text</label>
              <input type="text" name="services_heading_text" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
              <label>Services Paragraph Text</label>
              <textarea name="services_paragraph_text" class="form-control"></textarea>
            </div>

            <!-- Cards -->
            <div class="col-md-4 mb-3">
              <label>Card 1 Image</label>
              <input type="file" name="card_1_image" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <label>Card 2 Image</label>
              <input type="file" name="card_2_image" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <label>Card 3 Image</label>
              <input type="file" name="card_3_image" class="form-control">
            </div>

            <div class="col-md-4 mb-3">
              <label>Card 1 Text 1</label>
              <input type="text" name="card_1_text_1" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <label>Card 1 Text 2</label>
              <input type="text" name="card_1_text_2" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <label>Card 2 Text 1</label>
              <input type="text" name="card_2_text_1" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <label>Card 2 Text 2</label>
              <input type="text" name="card_2_text_2" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <label>Card 3 Text 1</label>
              <input type="text" name="card_3_text_1" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
              <label>Card 3 Text 2</label>
              <input type="text" name="card_3_text_2" class="form-control">
            </div>

            <!-- Home Image 2 -->
            <div class="col-md-6 mb-3">
              <label>Home Image 2</label>
              <input type="file" name="home_image_2" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
              <label>Home Image Heading Text</label>
              <input type="text" name="home_image_heading_text" class="form-control">
            </div>
            <div class="col-md-12 mb-3">
              <label>Home Image Paragraph Text</label>
              <textarea name="home_image_paragraph_text" class="form-control"></textarea>
            </div>

            <!-- Carousel 1 -->
            @for($i=1; $i<=3; $i++)
              <div class="col-md-4 mb-3">
                <label>Carousel 1 Image {{$i}}</label>
                <input type="file" name="carousel_1_image_{{$i}}" class="form-control">
              </div>
            @endfor

            <!-- Carousel 2 -->
            @for($i=1; $i<=15; $i++)
              <div class="col-md-3 mb-3">
                <label>Carousel 2 Image {{$i}}</label>
                <input type="file" name="carousel_2_image_{{$i}}" class="form-control">
              </div>
            @endfor

          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Guardar</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Editar (idéntico, con IDs para JS) -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <form id="editForm" enctype="multipart/form-data">
        <input type="hidden" id="edit_id" name="id">
        <div class="modal-header">
          <h5 class="modal-title">Editar Registro</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="row">
            <!-- Los mismos campos que en Crear -->
            <div class="col-md-6 mb-3">
              <label>Home Image 1</label>
              <input type="file" name="home_image_1" class="form-control">
            </div>
            <div class="col-md-6 mb-3">
              <label>Home Heading Text</label>
              <input type="text" id="edit_home_heading_text" name="home_heading_text" class="form-control">
            </div>
            <!-- Agrega aquí los demás campos si quieres que también se llenen dinámicamente -->
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Actualizar</button>
        </div>
      </form>
    </div>
  </div>
</div>
