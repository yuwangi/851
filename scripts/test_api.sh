#!/bin/bash

# Configuration
API_BASE="http://127.0.0.1:8080/api"
TEST_EMAIL="test_user_$(date +%s)@example.com"
TEST_PASS="password123"

echo "=== Chat API Self-Test Script ==="

# 1. Send Verification Code
echo "1. Testing send_code..."
RESP_CODE=$(curl -4 -s -X POST "$API_BASE/auth.php?action=send_code" \
     -H "Content-Type: application/json" \
     -d "{\"email\": \"$TEST_EMAIL\"}")
echo "Response: $RESP_CODE"

# Automatically extract code from JSON response
VERIF_CODE=$(echo $RESP_CODE | grep -o '"code":"[0-9]*"' | cut -d'"' -f4)

if [ -z "$VERIF_CODE" ]; then
    echo "Error: Could not extract verification code. Check if the API returned it."
    exit 1
fi
echo "Extracted Code: $VERIF_CODE"

# 2. Register
echo "2. Testing register..."
RESP_REG=$(curl -4 -s -X POST "$API_BASE/auth.php?action=register" \
     -H "Content-Type: application/json" \
     -d "{\"email\": \"$TEST_EMAIL\", \"password\": \"$TEST_PASS\", \"code\": \"$VERIF_CODE\"}")
echo "Response: $RESP_REG"

# 3. Login
echo "3. Testing login..."
# Store cookie for session
COOKIE_JAR="cookies.txt"
RESP_LOGIN=$(curl -4 -s -c $COOKIE_JAR -X POST "$API_BASE/auth.php?action=login" \
     -H "Content-Type: application/json" \
     -d "{\"email\": \"$TEST_EMAIL\", \"password\": \"$TEST_PASS\"}")
echo "Response: $RESP_LOGIN"

# 4. Send Message
echo "4. Testing send_message..."
RESP_MSG=$(curl -4 -s -b $COOKIE_JAR -X POST "$API_BASE/messages.php?action=send" \
     -H "Content-Type: application/json" \
     -d "{\"content\": \"Hello, this is a test message from $TEST_EMAIL\"}")
echo "Response: $RESP_MSG"

# 5. List Messages
echo "5. Testing list_messages..."
RESP_LIST=$(curl -4 -s -b $COOKIE_JAR -X GET "$API_BASE/messages.php?action=list")
echo "Response: $RESP_LIST"

# Cleanup
rm $COOKIE_JAR
echo "=== Test Completed ==="
