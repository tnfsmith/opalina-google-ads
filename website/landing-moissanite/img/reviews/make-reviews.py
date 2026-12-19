# Xu ly anh danh gia Shopee: lam sang, che ten (3 ky tu dau + 2 cuoi), che ma don, lam mo avatar, cat bo phan hoi cua shop.
# Anh goc (chua che) KHONG dua vao repo; nam o /mnt/project-files/landing-moissanite/reviews-shopee-2026-12-19/.
from PIL import Image, ImageDraw, ImageFont, ImageFilter
SRC='/mnt/project-files/landing-moissanite/reviews-shopee-2026-12-19/review-%d.png'
F=ImageFont.truetype('/usr/share/fonts/truetype/dejavu/DejaVuSans.ttf',25)
def mask_name(n): return n  # ten da che san trong CFG (ban goc chi o may lam viec)
# per image: list of blocks: (y0,y1 keep range, header y-range, avatar box or None, username x-range, name, order x-range incl icon)
CFG={
1:[(100,345,(100,185),None,(98,320),'kim***92',(560,845)),(725,1090,(725,808),None,(98,270),'med***et',(508,790))],
2:[(40,650,(40,122),(88,40,145,122),(150,302),'tra***79',(542,825))],
3:[(30,275,(30,112),(80,40,138,104),(144,335),'cam***gg',(575,858))],
4:[(30,275,(30,112),None,(94,290),'tra***97',(530,800)),(652,895,(652,735),(84,662,134,724),(142,298),'thu***06',(538,815))],
5:[(15,300,(15,97),(80,25,138,88),(144,348),'let***95',(588,865)),(678,1090,(678,760),None,(96,212),'thu***ee',(452,730))],
6:[(37,282,(37,119),None,(96,236),'dfe***oq',(476,770)),(628,872,(628,711),(80,640,138,700),(144,430),'tru***11',(670,942))],
}
for i,blocks in CFG.items():
    im=Image.open(SRC%i).convert('RGB').point(lambda v:min(255,int(v*255/185)))
    W=im.size[0]; parts=[]
    for (y0,y1,(hy0,hy1),av,(ux0,ux1),name,(ox0,ox1)) in blocks:
        d=ImageDraw.Draw(im)
        bg=im.getpixel((min(W-5,ox1+60),hy0+8))
        cy=(hy0+hy1)//2
        if av:
            box=tuple(av); reg=im.crop(box).filter(ImageFilter.GaussianBlur(10)); im.paste(reg,box[:2])
        # username
        d.rectangle((ux0,cy-20,ux1,cy+20),fill=bg)
        d.text((ux0+2,cy),mask_name(name),font=F,fill=(85,85,85),anchor='lm')
        # order id
        d.rectangle((ox0,cy-22,ox1,cy+22),fill=bg)
        d.text((ox0+4,cy),'••••••••••',font=F,fill=(110,110,110),anchor='lm')
        g=im.convert('L')
        def empty(y): return min(g.getpixel((x,y)) for x in range(222,640,2))>215
        def run(y,dirn):
            return all(empty(y+dirn*k) for k in range(6))
        # thu mo rong xuong toi 45px de tron dong chu cot trai
        ext=None
        for yy in range(y1,y1+45):
            if run(yy,1): ext=yy+3; break
        if ext:
            d.rectangle((660,y1-2,W,ext),fill=(255,255,255)); y1=ext
        else:
            yy=y1-1
            while yy>y0 and not run(yy,-1): yy-=1
            d.rectangle((215,yy-5,648,y1),fill=(255,255,255))
        parts.append(im.crop((0,y0,W,y1)))
    gap=24; H=sum(p.size[1] for p in parts)+gap*(len(parts)-1)+40
    out=Image.new('RGB',(W,H),(255,255,255)); y=20
    for p in parts: out.paste(p,(0,y)); y+=p.size[1]+gap
    # trim right whitespace
    out=out.crop((30,0,min(W,1780),H))
    out.save('/tmp/rv/out/opl-danh-gia-shopee-%d.jpg'%i,quality=86,optimize=True,progressive=True)
    print(i,out.size)
