<?php
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
\*                               */
$page_permissions = [1, 2, 3]; // Admin and Manager and Employee
include('page_access.php');

if (!isset($_REQUEST['po_id'])) {
  header("Location: view_purchase_order.php");
}
#if (!file_exists("stacked_pallets/po_id_".$_REQUEST['po_id'].".json")) {
  $po_id = $_REQUEST['po_id'];
  include("create_pallet.php");
#}
$po_data = json_decode(file_get_contents("stacked_pallets/po_id_".$_REQUEST['po_id'].".json"),true);
$_REQUEST['pallet_id']??=0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>PO <?=$_REQUEST['po_id']?> | Pallet Visualization</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include("head.php");?>

  <style>
    body { margin: 0; overflow: hidden; background: #ffffff; }
    canvas { display: block; }
    /* Tooltip styling */
    #tooltip {
      position: absolute;
      padding: 5px 10px;
      background: rgba(0, 0, 0, 0.75);
      color: #fff;
      font-size: 14px;
      border-radius: 4px;
      pointer-events: none;
      white-space: nowrap;
      display: none;
      z-index: 10;
    }
  </style>
</head>
<body>
  <!-- Tooltip container -->
  <div id="tooltip"></div>
  
  <!-- Load Three.js and OrbitControls -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/controls/OrbitControls.min.js"></script>

  <script>
      const po_data = JSON.parse('<?=file_get_contents("stacked_pallets/po_id_".$_REQUEST['po_id'].".json")?>')
      const pallet_count = po_data['pallets'].length - 1;
      const pallet_id = <?=$_REQUEST['pallet_id']?>;

      const scene = new THREE.Scene();
      scene.add(new THREE.GridHelper(48, 48));

      const renderer = new THREE.WebGLRenderer();
      renderer.setSize(window.innerWidth, window.innerHeight);
      document.body.appendChild(renderer.domElement);

      const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 1, 1000);
      camera.position.set(15, 35, 40);

      const controls = new THREE.OrbitControls(camera, renderer.domElement);
      controls.enableDamping = true;

      const tooltip = document.getElementById('tooltip');
      let currentIntersected = null;
      let mouse = new THREE.Vector2();
      var box_meshes = [];


    function onMouseMove(event) {
      mouse.x = (event.clientX / window.innerWidth) * 2 - 1;
      mouse.y = - (event.clientY / window.innerHeight) * 2 + 1;
      
      tooltip.style.left = event.clientX + 10 + "px";
      tooltip.style.top = event.clientY + 10 + "px";
    }
    window.addEventListener('mousemove', onMouseMove, false);

    const raycaster = new THREE.Raycaster();

    function create_box(current_box) {
        const new_box = new THREE.Mesh(new THREE.BoxGeometry(current_box['length'], current_box['width'], current_box['height']), new THREE.MeshBasicMaterial({ color:  current_box['color']}));
        new_box.position.set(current_box['coordinates'][0], current_box['coordinates'][1], current_box['coordinates'][2]);
        new_box['name'] = current_box['name'];
        box_meshes.push(new_box);
        scene.add(new_box);
        
        const edges = new THREE.EdgesGeometry(new THREE.BoxGeometry(current_box['length'], current_box['width'], current_box['height']) ); 
        const line = new THREE.LineSegments(edges, new THREE.LineBasicMaterial({color: 0xffffff})); 
        line.position.set(current_box['coordinates'][0], current_box['coordinates'][1], current_box['coordinates'][2]);
        scene.add(line);

    }

    po_data['pallets'][pallet_id].forEach((element) => create_box(element));
  
    function animate() {
      requestAnimationFrame(animate);
      controls.update();

      // Check intersections for tooltip.
      raycaster.setFromCamera(mouse, camera);
      const intersects = raycaster.intersectObjects(box_meshes);
      if (intersects.length > 0) {
        const intersected = intersects[0].object;
        if (currentIntersected !== intersected) {
          tooltip.innerHTML = intersected.name;
          tooltip.style.display = 'block';
        }
      } else {
        currentIntersected = null;
        tooltip.style.display = 'none';
      }

      renderer.render(scene, camera);
    }
    animate();

    window.addEventListener("resize", () => {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    });
  </script>
</body>
</html>

