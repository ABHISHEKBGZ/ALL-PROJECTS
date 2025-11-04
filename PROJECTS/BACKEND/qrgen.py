import qrcode

data=input('Enter the text or url: ').strip()
filename=input('Enter file name: ').strip()
qr=qrcode.QRCode(box_size=20,border=3)
qr.add_data(data)
image=qr.make_image(fill_color='black', back_color='white')
image.save(filename)
print(f"Qr code saved as {filename}")