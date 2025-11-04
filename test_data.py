import pandas as pd
excel_train = 'data.csv'
excel_test = 'test.csv'
manga = pd.read_csv(excel_train)
manga_test = pd.read_csv(excel_test)
name = open("name.txt",'r',encoding='utf-8')

def load_name(Name):
  taikhoan=[]
  truyen1=[]
  ten=''
  X=name.readline()
  for i in range(len(X)): #lặp qua từng đối tượng X
    if X[i]==',' or X[i]==']':
      taikhoan.append(ten)
      ten=''
    if X[i]!=',' and X[i]!=']' and X[i]!='\n':
      ten=ten+X[i]
  X=name.readline()
  for i in range(len(X)):
    if X[i]==',' or X[i]==']':
      truyen1.append(ten)
      ten=''
    else:
      ten=ten+X[i]
  return taikhoan, truyen1
taikhoan, truyen1 = load_name(name)
print('taikhoan: ', taikhoan)
print('truyen: ',truyen1)
count=list(i*0 for i in range(len(taikhoan)))

def load_data(ID_chu):
      like=[]
      ID_c=0
      for i in range(len(taikhoan)):
        if taikhoan[i] == ID_chu:
          ID_c=i
      for i in range(len(taikhoan)):
        if taikhoan[i] == ID_chu:
          for j in range(len(manga['tk'])):
                if manga['tk'][j]==i:
                      for k in range(len(manga['like'][j])):
                            if manga['like'][j][k:k+1]==':':
                                  like.append(int(manga['like'][j][0:k]))
      for j in range(len(like)):
            for i in range(len(manga['like'])):
                  for k in range(len(manga['like'][i])):
                        if manga['like'][i][k:k+1]==':':
                              if int(manga['like'][i][0:k])==like[j] and ID_c!=manga['tk'][i]:
                                    count[manga['tk'][i]]+=1
      Max = 0
      index = 0
      for i in range(len(taikhoan)):
            if count[i]> Max:
                  Max = count[i]
                  index = i
      return taikhoan[index],index
    
def Predict(Name):
      Ds_truyen=[]
      Ttruyen=[]
      Name_same,Index = load_data(name)
      for i in range(len(manga_test['tk'])):
            if Index == manga_test['tk'][i]:
                  Ds_truyen.append(int(manga_test['tk'][i]))
      for i in range(len(Ds_truyen)):
            if truyen1[Ds_truyen[i]] not in Ttruyen:
                  Ttruyen.append(truyen1[Ds_truyen[i]])
      print('Truyện gợi ý: ',Ttruyen)

Predict('bimbim')
    
    