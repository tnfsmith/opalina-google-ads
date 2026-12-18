from PIL import Image, ImageDraw, ImageFont, ImageFilter
W,H=1200,630
base='/home/user/opalina-google-ads/website/landing-moissanite/img/'
c=Image.new('RGB',(W,H))
# gradient bg
g=Image.linear_gradient('L').rotate(-60,expand=True).resize((W,H))
a=Image.new('RGB',(W,H),(11,42,34)); b=Image.new('RGB',(W,H),(5,18,14))
c=Image.composite(b,a,g)
# glow
glow=Image.new('RGBA',(W,H),(0,0,0,0)); d=ImageDraw.Draw(glow)
d.ellipse((760,-120,1320,380),fill=(200,164,87,70)); glow=glow.filter(ImageFilter.GaussianBlur(120))
c=Image.alpha_composite(c.convert('RGBA'),glow)
# photos
p1=Image.open(base+'opl-hop-qua-moissanite-trang.jpg').convert('RGB').crop((70,0,1130,1060)).resize((630,630),Image.LANCZOS)
c.paste(p1,(0,0))
# fade edge
fade=Image.new('L',(120,H)); 
for x in range(120): ImageDraw.Draw(fade).line((x,0,x,H),fill=int(255*x/119))
edge=c.crop((570,0,690,H)); 
bgpatch=Image.composite(b,a,g).crop((570,0,690,H)).convert('RGBA')
c.paste(Image.composite(bgpatch,edge,fade),(570,0))
p2=Image.open(base+'opl-hop-qua-moissanite-xanh-la.jpg').convert('RGB').crop((150,120,1050,1020)).resize((210,210),Image.LANCZOS)
m=Image.new('L',(210,210),0); ImageDraw.Draw(m).ellipse((0,0,209,209),fill=255)
ring=Image.new('RGBA',(226,226),(0,0,0,0)); ImageDraw.Draw(ring).ellipse((0,0,225,225),fill=(234,214,162,255))
c.alpha_composite(ring,(470,388)); c.paste(p2,(478,396),m)
F='/tmp/fonts/'
def font(f,s,w=None):
    ft=ImageFont.truetype(F+f,s)
    if w:
        try: ft.set_variation_by_axes([w])
        except Exception as e: print(e)
    return ft
d=ImageDraw.Draw(c)
gold=(234,214,162); white=(255,255,255)
x=720
d.text((x,92),'QUÀ NOEL & NĂM MỚI 2027',font=font('PlusJakartaSans%5Bwght%5D.ttf',22,700),fill=gold,spacing=4)
d.line((x,132,x+60,132),fill=gold,width=2)
d.text((x,150),'Moissanite',font=font('Lora%5Bwght%5D.ttf',74,600),fill=white)
d.text((x,232),'lấp lánh',font=font('Lora-Italic%5Bwght%5D.ttf',74,600),fill=gold)
d.text((x,338),'Bông tai & dây chuyền',font=font('PlusJakartaSans%5Bwght%5D.ttf',30,600),fill=white)
d.text((x,378),'bạc S925 xi bạch kim',font=font('PlusJakartaSans%5Bwght%5D.ttf',30,600),fill=white)
sm=font('PlusJakartaSans%5Bwght%5D.ttf',21,600)
y=446
for t in ['Kèm thẻ kiểm định GRA','Hỏa tốc 4 giờ nội thành TP.HCM']:
    d.ellipse((x,y+8,x+10,y+18),fill=gold); d.text((x+22,y),t,font=sm,fill=(230,236,232)); y+=36
d.text((x,550),'opalina.vn',font=font('Lora%5Bwght%5D.ttf',26,600),fill=gold)
c.convert('RGB').save('/tmp/og/opl-og-qua-moissanite-1200x630.jpg',quality=88,optimize=True,progressive=True)
