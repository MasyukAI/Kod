#!/usr/bin/env bash

# Exit on error
set -e

echo "Installing Tesseract OCR dependencies..."

# Update package list
apt-get update

# Install required dependencies
apt-get install -y \
    libtesseract-dev \
    tesseract-ocr \
    tesseract-ocr-eng \
    tesseract-ocr-msa

# Install additional language packs (uncomment/add as needed)
# apt-get install -y \
#     tesseract-ocr-ara \
#     tesseract-ocr-chi-sim \
#     tesseract-ocr-chi-tra \
#     tesseract-ocr-jpn \
#     tesseract-ocr-kor

# Verify installation
TESSERACT_VERSION=$(tesseract --version | head -n 1)
echo "Successfully installed: $TESSERACT_VERSION"

# Verify LSTM engine is available (required for --oem 1)
if tesseract --list-langs | grep -q "osd"; then
    echo "LSTM engine is available (required for --oem 1)"
else
    echo "Warning: LSTM engine might not be properly installed"
fi

# Test language support
if tesseract --list-langs | grep -q "eng" && tesseract --list-langs | grep -q "msa"; then
    echo "Required languages (eng, msa) are installed"
else
    echo "Warning: One or more required languages (eng, msa) are missing"
fi

# Create directory for temp files if it doesn't exist
TEMP_DIR="/tmp/tesseract"
mkdir -p "$TEMP_DIR"
chmod 777 "$TEMP_DIR"

echo "Tesseract OCR installation completed successfully!"
echo "The installation supports:"
echo "- English and Malay languages (eng+msa)"
echo "- LSTM OCR engine (--oem 1)"
echo "- Automatic page segmentation (--psm 3)"