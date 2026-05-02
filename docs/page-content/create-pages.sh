#!/bin/bash
# Create all pages, set parents, configure front page
set -e
WP="/tmp/wp"

create_page() {
  local title="$1"
  local slug="$2"
  local file="$3"
  local parent="${4:-0}"
  $WP post create "/tmp/$file" \
    --post_type=page \
    --post_title="$title" \
    --post_name="$slug" \
    --post_status=publish \
    --post_parent="$parent" \
    --porcelain
}

echo "=== Creating top-level pages ==="
HOME_ID=$(create_page "Home" "home" "page-home.html")
echo "Home: $HOME_ID"

SERVICES_ID=$(create_page "Services" "services" "page-services.html")
echo "Services: $SERVICES_ID"

ABOUT_ID=$(create_page "About" "about" "page-about.html")
echo "About: $ABOUT_ID"

EMERGENCY_ID=$(create_page "Emergency" "emergency" "page-emergency.html")
echo "Emergency: $EMERGENCY_ID"

CONTACT_ID=$(create_page "Contact" "contact" "page-contact.html")
echo "Contact: $CONTACT_ID"

echo "=== Creating service detail pages (parent: Services) ==="
for slug in tree-removal pruning hazardous-limb-removal stump-grinding storm-cleanup; do
  case "$slug" in
    tree-removal)            title="Tree Removal" ;;
    pruning)                 title="Pruning" ;;
    hazardous-limb-removal)  title="Hazardous Limb Removal" ;;
    stump-grinding)          title="Stump Grinding" ;;
    storm-cleanup)           title="Storm Cleanup" ;;
  esac
  ID=$(create_page "$title" "$slug" "page-service-${slug}.html" "$SERVICES_ID")
  echo "$title: $ID"
done

echo "=== Setting Home as front page ==="
$WP option update show_on_front 'page'
$WP option update page_on_front "$HOME_ID"

echo "=== Updating site title + tagline ==="
$WP option update blogname "McKenzie Valley Tree Service"
$WP option update blogdescription "ISA-certified arborist · McKenzie Valley · 24/7 storm response"

echo "=== Pages now in DB ==="
$WP post list --post_type=page --fields=ID,post_title,post_name,post_parent --orderby=menu_order --order=ASC

echo "=== Done ==="
