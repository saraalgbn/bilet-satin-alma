#!/bin/bash
# SQLite Database Terminal Viewer
# Usage: ./view_db_terminal.sh

DB_PATH="./bus_tickets.db"

if [ ! -f "$DB_PATH" ]; then
    echo "❌ Database file not found: $DB_PATH"
    exit 1
fi

echo "═══════════════════════════════════════════════════════════════════════════"
echo "                    🗄️  Bus Tickets DATABASE VIEWER"
echo "═══════════════════════════════════════════════════════════════════════════"
echo ""

# Get all tables
echo "📋 AVAILABLE TABLES:"
echo "───────────────────────────────────────────────────────────────────────────"
sqlite3 "$DB_PATH" "SELECT name FROM sqlite_master WHERE type='table' ORDER BY name;" | while read table; do
    count=$(sqlite3 "$DB_PATH" "SELECT COUNT(*) FROM $table;")
    printf "   %-20s %5d rows\n" "$table" "$count"
done
echo ""

# Show relationships
echo "🔗 FOREIGN KEY RELATIONSHIPS:"
echo "───────────────────────────────────────────────────────────────────────────"
sqlite3 "$DB_PATH" << 'EOF'
.mode column
.headers on
SELECT 
    m.name as 'Table',
    p."from" as 'Column',
    p."table" || '.' || p."to" as 'References'
FROM sqlite_master m
JOIN pragma_foreign_key_list(m.name) p
WHERE m.type = 'table'
ORDER BY m.name;
EOF
echo ""

# Interactive menu
while true; do
    echo "═══════════════════════════════════════════════════════════════════════════"
    echo "📊 QUICK ACTIONS:"
    echo "───────────────────────────────────────────────────────────────────────────"
    echo "  1) View all users"
    echo "  2) View all companies"
    echo "  3) View all trips"
    echo "  4) View all tickets"
    echo "  5) View all coupons"
    echo "  6) View recent bookings"
    echo "  7) Show table structure"
    echo "  8) Run custom SQL query"
    echo "  9) Open SQLite shell"
    echo "  0) Exit"
    echo ""
    read -p "Choose an option (0-9): " choice

    case $choice in
        1)
            echo ""
            echo "👥 ALL USERS:"
            sqlite3 -header -column "$DB_PATH" "SELECT id, email, first_name, last_name, role, credit FROM users;"
            echo ""
            ;;
        2)
            echo ""
            echo "🏢 ALL COMPANIES:"
            sqlite3 -header -column "$DB_PATH" "SELECT * FROM companies;"
            echo ""
            ;;
        3)
            echo ""
            echo "🚌 ALL TRIPS:"
            sqlite3 -header -column "$DB_PATH" "SELECT t.id, c.name as company, t.origin, t.destination, t.departure_date, t.price, t.available_seats FROM trips t JOIN companies c ON t.company_id = c.id LIMIT 20;"
            echo ""
            ;;
        4)
            echo ""
            echo "🎫 ALL TICKETS:"
            sqlite3 -header -column "$DB_PATH" "SELECT t.id, u.email as user, tr.origin || ' → ' || tr.destination as route, t.seat_number, t.status, t.final_price FROM tickets t JOIN users u ON t.user_id = u.id JOIN trips tr ON t.trip_id = tr.id LIMIT 20;"
            echo ""
            ;;
        5)
            echo ""
            echo "🎟️  ALL COUPONS:"
            sqlite3 -header -column "$DB_PATH" "SELECT * FROM coupons;"
            echo ""
            ;;
        6)
            echo ""
            echo "📝 RECENT BOOKINGS:"
            sqlite3 -header -column "$DB_PATH" "SELECT b.id, u.email as user, t.origin || ' → ' || t.destination as route, b.status, b.created_at FROM bookings b JOIN users u ON b.user_id = u.id JOIN trips t ON b.trip_id = t.id ORDER BY b.created_at DESC LIMIT 10;"
            echo ""
            ;;
        7)
            echo ""
            read -p "Enter table name: " table_name
            echo ""
            echo "📐 STRUCTURE OF TABLE: $table_name"
            sqlite3 -header -column "$DB_PATH" "PRAGMA table_info($table_name);"
            echo ""
            ;;
        8)
            echo ""
            read -p "Enter SQL query: " sql_query
            echo ""
            echo "📊 QUERY RESULTS:"
            sqlite3 -header -column "$DB_PATH" "$sql_query"
            echo ""
            ;;
        9)
            echo ""
            echo "🔧 Opening SQLite shell... (type .exit to return)"
            sqlite3 "$DB_PATH"
            echo ""
            ;;
        0)
            echo "👋 Goodbye!"
            exit 0
            ;;
        *)
            echo "❌ Invalid option. Please try again."
            ;;
    esac
    
    read -p "Press Enter to continue..."
    clear
done
