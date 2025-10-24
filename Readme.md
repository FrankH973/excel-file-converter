# Excel File Converter

A web-based tool for mapping and converting data between Excel files with different column structures.

## Features

- 📁 **Multi-format Support**: Upload Excel (.xlsx, .xls) or CSV files as source
- 🎯 **Visual Column Mapping**: Drag-and-drop interface for easy column mapping
- 🚫 **N/A Option**: Skip columns and leave them blank in the output
- 💾 **Save/Load Mappings**: Save your column mappings for reuse
- 👁️ **Live Preview**: See first 5 rows with current mapping before export
- ⬇️ **One-Click Export**: Download mapped data as Excel file

## How to Use

1. **Upload Files**
   - Upload your source file (Excel or CSV)
   - Upload your target template file (Excel)

2. **Map Columns**
   - Drag source columns to the left side of mapping rows
   - Drag target columns to the right side of mapping rows
   - Use "N/A - Skip Column" option to leave target columns blank

3. **Preview & Export**
   - Review the preview table to verify your mapping
   - Click "Convert & Download" to export the mapped file

4. **Save Mappings (Optional)**
   - Enter a mapping name and click "Save Mapping"
   - Load saved mappings anytime for reuse

## Technologies Used

- HTML5
- CSS3 (Modern gradient designs)
- JavaScript (Vanilla JS)
- [SheetJS (xlsx)](https://github.com/SheetJSdev/sheetjs) - Excel file processing
- [PapaParse](https://www.papaparse.com/) - CSV parsing

## Installation

Simply open `index.html` in a modern web browser. No installation or server required!
```bash
# Clone the repository
git clone https://github.com/FrankH973/excel-file-converter.git

# Navigate to project folder
cd excel-file-converter

# Open in browser
# Double-click index.html or open it in your browser
```

## Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge

## Features in Detail

### Enhanced Column Detection
- Automatically detects up to 100 columns
- Handles empty headers and sparse data
- Scans multiple rows for accurate column detection

### N/A Skip Option
- Leave specific target columns blank
- Visual indicators for skipped columns
- Preview shows which columns will be blank

### Saved Mappings
- Store frequently used mappings in browser localStorage
- Quick apply saved mappings
- Delete unused mappings

## Screenshots

[Add screenshots of your application here]

## Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## License

MIT License - feel free to use this project for personal or commercial purposes.

## Author

Frank H

## Support

If you encounter any issues or have questions, please open an issue on GitHub.
```

### 2. **.gitignore**
```
# OS generated files
.DS_Store
.DS_Store?
._*
.Spotlight-V100
.Trashes
ehthumbs.db
Thumbs.db

# Editor directories and files
.vscode/
.idea/
*.swp
*.swo
*~

# Test files
test/
*.test.js

# Logs
logs/
*.log
npm-debug.log*
```
License:
Pree license for experimental purpose.  Suggestions and improvement are welcomed. 