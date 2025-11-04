import pikepdf

old_pdf=pikepdf.Pdf.open("Pdfencription.py/Python_brochure.pdf")
no_extr=pikepdf.Permissions(extract=True)
old_pdf.save("pronew.pdf",
             encryption=pikepdf.Encryption(user="Abhishek01",
                                           owner="Abhishek",
                                           allow=no_extr))