#!/usr/bin/env python3
"""Make the QR code printed on the care guide booklets' closing panel.

It opens the booking page on the live site. Plum (#2B2347 ink, for the
strongest contrast a phone camera can read) on white, with the standard
four-module quiet zone, error correction M. Run again if the booking page
address changes:

    python3 -m venv /tmp/qr && /tmp/qr/bin/pip install qrcode pillow
    /tmp/qr/bin/python bin/make-booklet-qr.py

Added 22 Dec 2026 (client: "Add the QR code").
"""
import os
import qrcode

URL = 'https://continuitycareservices.co.uk/contact-us/'
OUT = os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), 'assets/images/qr/book-a-consultation.png')

qr = qrcode.QRCode(error_correction=qrcode.constants.ERROR_CORRECT_M, box_size=20, border=4)
qr.add_data(URL)
qr.make(fit=True)
qr.make_image(fill_color='#2B2347', back_color='white').save(OUT)
print(OUT, qr.version)
