# OCAC Excel Import Fix

The OCAC workbook uses headings such as `Dist.Name`, `Laptop Delivery Location`,
`Product Serail No`, and `Name of the Signing Authority`.

`app/Imports/OcacLaptopImport.php` now normalizes heading keys by removing
punctuation and spaces before reading values. This prevents the `Dist.Name`
heading from being missed by the default Laravel Excel slug formatter.

The date parser explicitly supports `dd.mm.yyyy`, `dd/mm/yyyy`, `dd-mm-yyyy`,
and `yyyy-mm-dd`, as well as Excel numeric date values.

The supplied workbook contains 371 data rows. All 371 have district,
delivery-location, signing-authority, and serial-number values. However, serial
`8G001J4` appears twice (Excel rows 55 and 61). The importer intentionally
rejects a duplicate serial if it already exists in the database or was imported
from an earlier row, so review that source duplicate before expecting all 371
rows to import.
