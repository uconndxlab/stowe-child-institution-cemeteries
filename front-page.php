<?php

/** Institution Cemeteries Project Template, front-page.php */
get_header();

$args = array(
    'post_type' => 'institution-cemetery',
    'posts_per_page' => -1,
    'paged' => get_query_var('paged'),
);

// if $_GET['aof'] is set, filter by type

if (isset($_GET['aof'])) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'institution_type',
            'field' => 'slug',
            'terms' => $_GET['aof'],
            'per_page' => -1,
            'paged' => get_query_var('paged'),
        ),
    );
}

$institution_cemteries = new WP_Query($args);

?>
<?php echo do_shortcode('[fl_builder_insert_layout id=38]'); ?>

<!--mapbox-->
<link href="https://api.mapbox.com/mapbox-gl-js/v3.0.1/mapbox-gl.css" rel="stylesheet">
<script src="https://api.mapbox.com/mapbox-gl-js/v3.0.1/mapbox-gl.js"></script>

<section id="map-start">
<div style="position: relative">
      <div class="filter-container" style="position: absolute; z-index: 100; right: 45px; top: 10px ">
        <div style="display: flex; flex-direction:column;">
          <form role="search" id="search-form">
            <input id="search-bar" type="text" placeholder="Search Institution Cemetery" style="position: relative; left: 10px;"></input>
            <!-- <button id="search-btn" type="submit" class="btn btn-search"> -->
              <i class="fa-solid fa-magnifying-glass" style="position: relative; right: 20px">
              </i>
            <!-- </button> -->
          </form>  
        <div style="display: flex;justify-content:flex-end;padding:11px 11px 0px 0px">
        <!-- <button class="filter-button"><i class="fa-solid fa-filter" id="filter-toggle"></i></button>-->
        <section class="filters">
          <div>
            <p style="margin-bottom:5px;"><strong>Types of Facilities:</strong></p>
            <div class="label-contain">
                <?php
                // Get all terms from the institution_type taxonomy
                $terms = get_terms( array(
                    'taxonomy' => 'institution_type',
                    'orderby' => 'name',
                    'order' => 'ASC',
                    'hide_empty' => false, // Show all terms, even if they are not assigned to any posts
                ) );

                // Check if there are terms
                if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                    foreach ( $terms as $term ) {
                    ?>
                    <label for="filter-<?php echo esc_attr( $term->term_id ); ?>" class="checkbox-contain">
                        <input type="checkbox" id="filter-<?php echo esc_attr( $term->term_id ); ?>" value="<?php echo esc_attr( $term->term_id ); ?>" class="category">
                        <span class="checkmark" style="font-weight:400;"><?php echo esc_html( $term->name ); ?></span>
                    </label>
                    <?php
                    }
                }
                ?>
            </div>

          </div>
          <div>
            <label for="state"><strong>State:</strong></label>
            <br>
            <select id="state" class="" name="state">
              <option value="all">All</option>
            </select>
          </div>
  
        </section>
        </div>
        </div>
      </div>
      
      <div id="map" class="mapboxgl-map">
            <ul id="cemeteries-list" class="" style="height:100vh">        
      </div>

</section>

<?php get_footer(); ?>

<script>
const cemeterylist = document.querySelector('#cemeteries-list');
const searchForm = document.querySelector("#search-form");
const categories = document.querySelectorAll('.category');
const stateOption = document.getElementById('state');

// Initialize variables
let cemeteries = []; // Holds all cemetery data
let filteredCemeteries = []; // Holds filtered cemeteries
let currentMarkers = []; // To keep track of the current markers on the map
let filters = {
  tags: [],
  state: 'all', // Default to 'all' for state filter
};

// Set up mapbox
mapboxgl.accessToken = 'pk.eyJ1IjoidGhlbmF0YXR0YWNrIiwiYSI6ImNscHZsbnQ1eTA1ZWsyam54eDEyaWJxZmEifQ.wHJKEX_kIr4v6ouiydlwRw';
const map = new mapboxgl.Map({
  container: 'map',
  center: [-77.5, 41],
  zoom: 6
});

map.addControl(new mapboxgl.NavigationControl());
map.setStyle('mapbox://styles/uconndxgroup/clua5v1ze01ih01nwfjod29sl');

// Fetch cemetery data
async function getAllCemeteries() {
  const response = await fetch('https://institution-cemeteries.dxgdev.info/wp-json/wp/v2/cemetery?per_page=100');
  return await response.json();
}

// Render the list of cemeteries
const renderList = (cemeteries) => {
  // Clear current markers
  currentMarkers.forEach(marker => marker.remove());
  cemeterylist.innerHTML = ''; // Clear the list

  cemeteries.forEach(element => {
    // Create and set up marker
    const el = document.createElement('div');
    el.classList.add('marker-red');  // Add the default marker class
    // Check if there is a featured image and its alt text
    const imageUrl = element.featured_image_acf?.url || '';
    const imageAlt = element.featured_image_acf?.alt || 'No Image Available';

    // Create the HTML content for the popup
    let popupContent = `
        <h3 style="font-size:20px;line-height:24px;margin-top:12px;color:#000;">${element.title.rendered}</h3>
        <p><strong>${element.acf.city}, ${element.acf.state}</strong></p>
        <p>Operational Years: ${element.acf.years_of_operation}</p>
        <a href="${element.link}">LEARN MORE</a>
    `;

    // Check if the image URL is available and add the image HTML if true
    if (element.featured_image_acf && element.featured_image_acf.url) {
        popupContent = `
            <div style="text-align: center;">
                <img src="${element.featured_image_acf.url}" alt="${element.featured_image_acf.alt || 'No Image Available'}" style="max-width: 100%; height: auto; margin-bottom: 5px; border-radius:5px 5px 0px 0px">
            </div>
            ${popupContent}
        `;
    }

    // Create and add marker to map
    const marker = new mapboxgl.Marker(el)
    .setLngLat([Number(element.acf.longitude), Number(element.acf.latitude)])
    .setPopup(new mapboxgl.Popup({ offset: 25 })
        .setHTML(popupContent))  // Use the popup content with or without image
    .addTo(map);


    // Add event listener for marker click to toggle class
    marker.getElement().addEventListener('click', () => {
      // Remove "marker-red-clicked" from all markers
      currentMarkers.forEach(m => m.getElement().classList.remove('marker-red-clicked'));
      // Add "marker-red-clicked" to the clicked marker
      marker.getElement().classList.add('marker-red-clicked');
    });

    // Add listener for when the popup is closed
    marker.getPopup().on('close', () => {
      // When the popup is closed, remove "marker-red-clicked" class and revert to "marker-red"
      marker.getElement().classList.remove('marker-red-clicked');
    });

    currentMarkers.push(marker); // Add marker to the array
  });
};

// Utility to populate state dropdown from cemetery data
function populateStateDropdown(cemeteries) {
  const states = new Set();

  // Loop through each cemetery and collect unique states
  cemeteries.forEach(cemetery => {
    if (cemetery.acf?.state) {
      states.add(cemetery.acf.state);
    }
  });

  // Convert Set to Array and sort alphabetically
  const sortedStates = Array.from(states).sort();

  // Get the state select element
  const stateSelect = document.getElementById('state');

  // Clear any existing options except "All"
  stateSelect.innerHTML = '<option value="all">All</option>';

  // Append each state as an option
  sortedStates.forEach(state => {
    const option = document.createElement('option');
    option.value = state;
    option.textContent = state;
    stateSelect.appendChild(option);
  });
}

// Filter cemeteries based on active filters
const filterCemeteries = () => {
  filteredCemeteries = cemeteries.filter(element => {
    // Ensure element.institution_type is an array of term IDs
    const elementTypes = Array.isArray(element.institution_type) ? element.institution_type : [];

    // Filter by institution_type (term IDs)
    const matchesTypes = filters.tags.length === 0 || filters.tags.some(tag => elementTypes.includes(Number(tag)));

    // Filter by state
    const matchesState = filters.state === 'all' || element.acf.state === filters.state;

    return matchesTypes && matchesState;
  });
  renderList(filteredCemeteries); // Render filtered cemeteries
};

// Event listener for category checkboxes
categories.forEach(category => {
  category.addEventListener('change', () => {
    if (category.checked) {
      filters.tags.push(category.value);
    } else {
      filters.tags = filters.tags.filter(tag => tag !== category.value);
    }
    filterCemeteries(); // Reapply filters
  });
});

// Event listener for state dropdown
stateOption.addEventListener('change', () => {
  filters.state = stateOption.value;
  filterCemeteries(); // Reapply filters
});

// Event listener for search form
searchForm.addEventListener('submit', function (e) {
  e.preventDefault();
  const query = document.querySelector('#search-bar').value.toLowerCase();
  filteredCemeteries = cemeteries.filter(cemetery => cemetery.title.rendered.toLowerCase().includes(query));
  renderList(filteredCemeteries);
});

// Fetch cemeteries and initialize the map
window.addEventListener('DOMContentLoaded', async () => {
  cemeteries = await getAllCemeteries();
  filteredCemeteries = cemeteries; // Initialize with all cemeteries
    populateStateDropdown(cemeteries); // populate dropdown

  renderList(filteredCemeteries);

  const categories = document.querySelectorAll('.category'); // Requery after DOM load

  categories.forEach(category => {
    category.addEventListener('change', () => {
      if (category.checked) {
        filters.tags.push(category.value);  // Add term ID to the filter
      } else {
        filters.tags = filters.tags.filter(tag => tag !== category.value); // Remove term ID from filter
      }
      filterCemeteries(); // Reapply filters
    });
  });
});

window.addEventListener('load', function () {
  map.resize()
});

// Remove WordPress container
const mapSection = document.querySelector('#map-start');
const parentDiv = mapSection.closest('div');
parentDiv.classList.remove('container');

</script>