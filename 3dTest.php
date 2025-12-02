<?php
/*                               *\
 * MANDATORY PERMISSION SETTINGS *
\*                               */
$page_permissions = [1, 2, 3]; // Admin and Manager and Employee
include('page_access.php');

if (!isset($_REQUEST['po_id'])) {
  header("Location: purchase_order.php");
}
if (!file_exists("stacked_pallets/po_id_".$_REQUEST['po_id'].".json")) {
  $po_id = $_REQUEST['po_id'];
  include("create_pallet.php");
}
$po_data = json_decode(file_get_contents("stacked_pallets/po_id_".$_REQUEST['po_id'].".json"),true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>10 Boxes on Pallet with Tooltips</title>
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
    // --- Scene, Camera, Renderer Setup ---
    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0xffffff); // White background

    // We'll use inches as our unit. The pallet covers 48 inches × 48 inches.
    const camera = new THREE.PerspectiveCamera(75, window.innerWidth / window.innerHeight, 1, 1000);
    camera.position.set(60, 80, 100);

    const renderer = new THREE.WebGLRenderer({ antialias: true });
    renderer.setSize(window.innerWidth, window.innerHeight);
    document.body.appendChild(renderer.domElement);

    const controls = new THREE.OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;

    // --- Global Settings ---
    const palletWidth = 48;  // inches
    const palletDepth = 48;  // inches
    const palletHeight = 2;  // inches (thickness of pallet)
    const boxGap = 0;     // gap between boxes (inches)

    // --- Define Box Sizes (width, depth, height in inches) ---


    var boxSizes = [];
    for (var i = 0; i < po_data['pallets'][0].length; i++) {
      boxSizes.push([po_data['pallets'][0][i]['length'], po_data['pallets'][0][i]['width'], po_data['pallets'][0][i]['height']]);
    }
    

    // --- Pastel Colors with names ---
    var pastelColors = [];
    for (var i = 0; i < po_data['pallets'][0].length; i++) {
      pastelColors.push({value:po_data['pallets'][0][i]['color'], name:po_data['pallets'][0][i]['name']});
    }


    // --- Create the Pallet --- 
    // Pallet is a box of 48×2×48. We position it so that its lower left corner is at (0,0,0)
    // Meaning its center will be at (24, palletHeight/2, 24)
    const palletGeometry = new THREE.BoxGeometry(palletWidth, palletHeight, palletDepth);
    const palletMaterial = new THREE.MeshStandardMaterial({ color: 0x8B4513 });
    const pallet = new THREE.Mesh(palletGeometry, palletMaterial);
    pallet.position.set(palletWidth/2, palletHeight/2, palletDepth/2);
    scene.add(pallet);

    // --- Box Placement Algorithm ---
    // We want exactly 10 boxes on a single layer.
    // We'll place boxes using a simple "flow" layout (left-to-right, then new row) within [0, palletWidth] and [0, palletDepth].
    const boxMeshes = []; // To store boxes for tooltip hover detection

    let xCursor = 0;
    let zCursor = 0;
    let rowMaxDepth = 0;
    let boxesPlaced = 0;
    const maxBoxes = <?=count($po_data['pallets'][0])?>;

    // We will attempt to place boxes in order. If a randomly chosen box doesn't fit in the remaining row space,
    // we move to the next row.
    
    while (boxesPlaced < maxBoxes) {
      // pick a random size and color
      const sizeIndex = boxesPlaced;
      const [bw, bd, bh] = boxSizes[sizeIndex];
      const colorObj = boxesPlaced;

      // If the box does not fit in the current row (x-direction), move to next row.
      if (xCursor + bw > palletWidth) {
        xCursor = 0;
        zCursor += rowMaxDepth + boxGap;
        rowMaxDepth = 0;
      }

      // Check if the box fits in the pallet depth.
      if (zCursor + bd > palletDepth) {
        // If it doesn't fit, break out; in a real app you might try a smaller box.
        break;
      }

      // Create the box geometry and material.
      const boxGeometry = new THREE.BoxGeometry(bw, bh, bd);
      const boxMaterial = new THREE.MeshStandardMaterial({ color: colorObj.value });
      const boxMesh = new THREE.Mesh(boxGeometry, boxMaterial);
      
      // Position the box so its lower left corner (in the pallet plane) is at (xCursor, zCursor).
      // For proper centering of a box, add half its width/depth along x and z, and set y so it sits on top of the pallet.
      boxMesh.position.set(
        xCursor + bw / 2,
        palletHeight + bh / 2,
        zCursor + bd / 2
      );
      // Store the color name in userData for tooltip use.
      boxMesh.userData.colorName = colorObj.name;
      scene.add(boxMesh);
      boxMeshes.push(boxMesh);

      // Also add edge lines (for visible borders)
      const edges = new THREE.EdgesGeometry(boxGeometry);
      const lineMaterial = new THREE.LineBasicMaterial({ color: 0x000000 });
      const edgeLines = new THREE.LineSegments(edges, lineMaterial);
      edgeLines.position.copy(boxMesh.position);
      scene.add(edgeLines);

      // Update cursors for next box.
      xCursor += bw + boxGap;
      if (bd > rowMaxDepth) rowMaxDepth = bd;
      
      boxesPlaced++;
    }

    // --- Lighting ---
    scene.add(new THREE.AmbientLight(0xaaaaaa));
    const directionalLight = new THREE.DirectionalLight(0xffffff, 0.8);
    directionalLight.position.set(100, 150, 100);
    scene.add(directionalLight);

    // --- Tooltip Setup ---
    const tooltip = document.getElementById('tooltip');
    let currentIntersected = null;
    let mouse = new THREE.Vector2();

    // Update mouse coordinates on move.
    function onMouseMove(event) {
      mouse.x = (event.clientX / window.innerWidth) * 2 - 1;
      mouse.y = - (event.clientY / window.innerHeight) * 2 + 1;
      
      // Position tooltip near the cursor.
      tooltip.style.left = event.clientX + 10 + "px";
      tooltip.style.top = event.clientY + 10 + "px";
    }
    window.addEventListener('mousemove', onMouseMove, false);

    const raycaster = new THREE.Raycaster();

    // --- Animation Loop ---
    function animate() {
      requestAnimationFrame(animate);
      controls.update();

      // Check intersections for tooltip.
      raycaster.setFromCamera(mouse, camera);
      const intersects = raycaster.intersectObjects(boxMeshes);
      if (intersects.length > 0) {
        // We assume the first intersected is the closest.
        const intersected = intersects[0].object;
        // Only update tooltip if we have a new intersected box.
        if (currentIntersected !== intersected) {
          currentIntersected = intersected;
          tooltip.innerHTML = intersected.userData.colorName;
          tooltip.style.display = 'block';
        }
      } else {
        currentIntersected = null;
        tooltip.style.display = 'none';
      }

      renderer.render(scene, camera);
    }
    animate();

    // --- Resize Handler ---
    window.addEventListener("resize", () => {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    });
  </script>
</body>
</html>

