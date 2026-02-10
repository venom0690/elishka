<?php
$page = "catalog";
$fun = "add";
include_once('head_nav.php');
include_once('config.php');

// === Fetch Categories ===
$categoryQuery  = "SELECT id, name FROM categories ORDER BY name ASC";
$categoryResult = mysqli_query($coni, $categoryQuery);

// === Fetch Subcategories ===
$subcategoryQuery  = "SELECT id, category_id, name FROM subcategories ORDER BY name ASC";
$subcategoryResult = mysqli_query($coni, $subcategoryQuery);
$subcategoriesByCategory = [];
while ($row = mysqli_fetch_assoc($subcategoryResult)) {
    $subcategoriesByCategory[$row['category_id']][] = $row;
}

// === Fetch Classifications ===
$classificationsQuery   = "SELECT id, type, value FROM classifications ORDER BY type, value";
$classificationsResult  = mysqli_query($coni, $classificationsQuery);
$classifications = [];
while ($row = mysqli_fetch_assoc($classificationsResult)) {
    $classifications[$row['type']][] = $row;
}
?>

<div class="layout-page">
<?php include_once('nav_search.php'); ?>
<div class="content-wrapper">
<div class="container-xxl flex-grow-1 container-p-y">

<div class="row">
<div class="col-xl">
<div class="card shadow-sm mb-4">
<div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0"><i class="bx bx-plus-circle me-2"></i> Add New Product</h5>
    <small class="text-muted">Elleishka Bags & Clutches</small>
</div>

<div class="card-body">
<form id="productForm" enctype="multipart/form-data" method="post" action="productAdd.php">
    <input type="hidden" name="primary_image_index" id="primary_image_index" value="0">

    <!-- Category + Subcategory -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label text-primary">Category</label>
            <select id="category" name="category_id" class="form-select" required>
                <option value="">-- Select Category --</option>
                <?php while ($row = mysqli_fetch_assoc($categoryResult)) { ?>
                    <option value="<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['name']); ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="col-md-6" id="subcategory-wrapper" style="display:none;">
            <label class="form-label text-primary">Subcategory (Optional)</label>
            <select id="subcategory" name="subcategory_id" class="form-select">
                <option value="">-- Select Subcategory --</option>
            </select>
        </div>
    </div>

    <!-- Product Details -->
    <div class="row mb-3">
        <div class="col-md-3">
            <label class="form-label text-primary">Product Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label text-primary">SKU</label>
            <input type="text" name="sku" class="form-control" required>
        </div>
        <div class="col-md-2">
            <label class="form-label text-primary">Price (₹)</label>
            <input type="number" name="price" class="form-control" min="1" step="0.01" required>
        </div>
        <div class="col-md-2">
            <label class="form-label text-primary">Strike Price (₹)</label>
            <input type="number" name="strike_price" class="form-control" min="1" step="0.01">
        </div>
        <div class="col-md-2">
            <label class="form-label text-primary">Opening Stock</label>
            <input type="number" name="opening_stock" class="form-control" min="0" value="0" required>
        </div>
    </div>

    <!-- Stock & Return -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label text-primary">Stock Status</label>
            <select name="stock_status" class="form-select" required>
                <option value="">Select</option>
                <option value="in-stock">In Stock</option>
                <option value="out-of-stock">Out of Stock</option>
                <option value="pre-order">Pre-order</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label text-primary">Return Policy</label>
            <select name="return_policy" class="form-select" required>
                <option value="">Select</option>
                <option value="no-returns">No Returns</option>
                <option value="24Hrs">24 Hrs Return</option>
            </select>
        </div>
    </div>

    <!-- Shipping -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label text-primary">Free Shipping Threshold (₹)</label>
            <input type="number" name="shipping_threshold" class="form-control" min="0" step="0.01" required>
        </div>
        <div class="col-md-6">
            <label class="form-label text-primary">Shipping Charge (₹)</label>
            <input type="number" name="shipping_charge" class="form-control" min="0" step="0.01" required>
        </div>
    </div>

    <!-- Descriptions -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label text-primary">Product USP</label>
            <textarea name="usp" class="form-control" required></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label text-primary">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
    </div>

    <!-- Material -->
    <div class="row mb-3">
        <div class="col-md-12">
            <label class="form-label text-primary">Material Details</label>
            <textarea name="material" class="form-control" required></textarea>
        </div>
    </div>

    <!-- Specifications & Remarks -->
    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label text-primary">Specifications</label>
            <textarea name="specifications" class="form-control" required></textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label text-primary">Remarks</label>
            <textarea name="remarks" class="form-control"></textarea>
        </div>
    </div>

    <!-- === Color Variants === -->
    <h6 class="text-primary mt-4">Available Color Variants</h6>
    <small class="text-muted">Each variant must have between <strong>3</strong> and <strong>6</strong> images.</small>
    <div id="color-wrapper">
        <div class="color-row border rounded p-3 mb-3">
            <label class="form-label">Upload Images for Color Variant</label>
            <input type="file" name="color_images_0[]" accept=".jpg,.jpeg,.png,.webp" multiple class="form-control color-image-input">
            <input type="hidden" name="color_hex[]" value="#cccccc">
            <div class="color-preview mt-2 d-flex flex-wrap"></div>
        </div>
    </div>
    <button type="button" id="add-color" class="btn btn-sm btn-secondary mb-3">+ Add Another Color Variant</button>

    <!-- === Product Images === -->
    <h6 class="text-primary mt-4">Default Product Images (1–6)</h6>
    <input type="file" id="product-images" name="product_images[]" accept=".jpg,.jpeg,.png,.webp" multiple required>
    <div id="preview" class="mt-3 d-flex flex-wrap"></div>
    <small class="text-muted">Click an image below to set as <strong>Primary</strong>.</small>

    <div class="mt-4">
        <button type="submit" class="btn btn-primary">
            <i class="bx bx-check-circle me-1"></i> Save Product
        </button>
    </div>
</form>

<div class="progress mt-3" style="display:none; height:25px;">
    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width:0%">0%</div>
</div>

</div></div></div></div></div></div>

<style>
#preview, .color-preview { display: flex; flex-wrap: wrap; margin-top: 10px; }
.preview-item { text-align: center; width: 110px; margin: 5px; }
.thumb { border: 2px solid #ccc; border-radius: 4px; cursor: pointer; transition: border .2s; width:100px; height:100px; object-fit:cover; }
.thumb.primary { border: 3px solid #007bff; }
.color-swatch { width: 25px; height: 25px; border: 1px solid #ccc; border-radius: 4px; margin-top: 5px; }
</style>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// === SUBCATEGORY LOAD ===
const subs = <?php echo json_encode($subcategoriesByCategory); ?>;
document.getElementById('category').addEventListener('change', e=>{
  const id=e.target.value, subSel=document.getElementById('subcategory');
  const wrap=document.getElementById('subcategory-wrapper');
  subSel.innerHTML='<option value="">-- Select Subcategory --</option>';
  if(id && subs[id]){subs[id].forEach(s=>{subSel.innerHTML+=`<option value="${s.id}">${s.name}</option>`});wrap.style.display="block";}
  else wrap.style.display="none";
});

// === ADD COLOR VARIANT ===
let colorIndex=1;
document.getElementById('add-color').addEventListener('click',()=>{
  const wrap=document.getElementById('color-wrapper');
  const div=document.createElement('div');
  div.className='color-row border rounded p-3 mb-3';
  div.innerHTML=`
    <label class="form-label">Upload Images for Color Variant</label>
    <input type="file" name="color_images_${colorIndex}[]" accept=".jpg,.jpeg,.png,.webp" multiple class="form-control color-image-input" required>
    <input type="hidden" name="color_hex[]" value="#cccccc">
    <div class="color-preview mt-2 d-flex flex-wrap"></div>
    <button type="button" class="btn btn-sm btn-danger mt-2 remove-color">Remove Variant</button>`;
  wrap.appendChild(div);
  colorIndex++;
});
document.addEventListener('click',e=>{if(e.target.classList.contains('remove-color'))e.target.closest('.color-row').remove();});

// === COLOR HEX DETECTION + PREVIEW ===
document.addEventListener('change',e=>{
  if(e.target.classList.contains('color-image-input')){
    const input=e.target,preview=input.closest('.color-row').querySelector('.color-preview');
    const hexInput=input.closest('.color-row').querySelector('input[name="color_hex[]"]');
    const files=Array.from(input.files);
    if(files.length<3 || files.length>6){
      alert("⚠️ Please select between 3 and 6 images for each color variant.");
      input.value='';return;
    }
    preview.innerHTML='';
    files.forEach(file=>{
      const reader=new FileReader();
      reader.onload=ev=>{
        const img=new Image();img.src=ev.target.result;
        img.onload=function(){
          const c=document.createElement('canvas'),ctx=c.getContext('2d');
          c.width=10;c.height=10;ctx.drawImage(img,0,0,10,10);
          const d=ctx.getImageData(5,5,1,1).data;
          const hex=rgbToHex(d[0],d[1],d[2]);
          hexInput.value=hex;
          preview.innerHTML+=`<div class="preview-item"><img src="${ev.target.result}" class="thumb mb-1"><div class="color-swatch" style="background:${hex}" title="${hex}"></div></div>`;
        };
      };
      reader.readAsDataURL(file);
    });
  }
});
function rgbToHex(r,g,b){return"#"+[r,g,b].map(x=>x.toString(16).padStart(2,'0')).join('');}

// === PRODUCT IMAGE PREVIEW + PRIMARY SELECT ===
const input=document.getElementById('product-images');
const preview=document.getElementById('preview');
const primaryIndex=document.getElementById('primary_image_index');
input.addEventListener('change',()=>{
  preview.innerHTML='';
  Array.from(input.files).forEach((file,index)=>{
    const reader=new FileReader();
    reader.onload=ev=>{
      const div=document.createElement('div');
      div.className='preview-item';
      div.innerHTML=`<img src="${ev.target.result}" data-index="${index}" class="thumb ${index===0?'primary':''}">`;
      preview.appendChild(div);
    };
    reader.readAsDataURL(file);
  });
  primaryIndex.value=0;
});
preview.addEventListener('click',e=>{
  if(e.target.classList.contains('thumb')){
    document.querySelectorAll('.thumb').forEach(img=>img.classList.remove('primary'));
    e.target.classList.add('primary');
    primaryIndex.value=e.target.dataset.index;
  }
});

// === AJAX FORM SUBMIT ===
document.getElementById('productForm').addEventListener('submit',e=>{
  e.preventDefault();
  const fd=new FormData(e.target);
  const xhr=new XMLHttpRequest();
  const bar=document.querySelector('.progress-bar');
  const progress=document.querySelector('.progress');
  progress.style.display='block';
  xhr.upload.onprogress=ev=>{
    if(ev.lengthComputable){
      const pct=Math.round((ev.loaded/ev.total)*100);
      bar.style.width=pct+'%';
      bar.textContent=pct+'%';
    }
  };
  xhr.onload=()=>{
    if(xhr.status===200){
      let res;
      try{res=JSON.parse(xhr.responseText);}catch{return Swal.fire('Error','Invalid server response','error');}
      if(res.status==='success'){
        const d=res.data;
        const thumbs=(d.color_variants||[]).map(p=>`<img src="${p}" width="50" height="50" style="margin:3px;border-radius:4px;">`).join('');
        Swal.fire({
          icon:'success',
          title:'🎉 Product Added!',
          html:`<div style="text-align:left;line-height:1.6">
            <b>Category:</b> ${d.category||'—'}<br>
            <b>Subcategory:</b> ${d.subcategory||'—'}<br>
            <b>Classification:</b> ${d.classification||'—'}<br>
            <b>Product Name:</b> ${d.name}<br>
            <b>SKU:</b> ${d.sku}<br>
            <b>Images Uploaded:</b> ${d.images_count}<br>
            ${thumbs?'<b>Color Variants:</b><br>'+thumbs:''}
          </div>`,
          confirmButtonText:'OK',
          confirmButtonColor:'#3085d6'
        }).then(()=>{
          e.target.reset();
          preview.innerHTML='';
          document.getElementById('color-wrapper').innerHTML='';
          window.location.href='product-categories.php';
        });
      } else Swal.fire('Error',res.message||'Failed to add product.','error');
    }
  };
  xhr.onerror=()=>Swal.fire('Error','Network error','error');
  xhr.open('POST',e.target.action,true);
  xhr.send(fd);
});
</script>

<?php include_once('footer.php'); ?>
