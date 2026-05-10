from flask import Flask, render_template, request, redirect, url_for
import sqlite3

app = Flask(__name__)

def init_db():
    conn = sqlite3.connect('database.db')
    cursor = conn.cursor()

    cursor.execute('''CREATE TABLE IF NOT EXISTS books 
                      (id INTEGER PRIMARY KEY, title TEXT, author TEXT, isbn TEXT, status TEXT)''')

    cursor.execute('''CREATE TABLE IF NOT EXISTS members 
                      (id INTEGER PRIMARY KEY, name TEXT, school_id TEXT)''')
    conn.commit()
    conn.close()

@app.route('/')
def dashboard():
    conn = sqlite3.connect('database.db')
    cursor = conn.cursor()
    book_count = cursor.execute('SELECT COUNT(*) FROM books').fetchone()[0]
    member_count = cursor.execute('SELECT COUNT(*) FROM members').fetchone()[0]
    conn.close()
    return render_template('dashboard.html', book_count=book_count, member_count=member_count)

@app.route('/books', methods=['GET', 'POST'])
def books():
    conn = sqlite3.connect('database.db')
    cursor = conn.cursor()
    
    if request.method == 'POST':
        title = request.form['title']
        author = request.form['author']
        isbn = request.form['isbn']
        cursor.execute('INSERT INTO books (title, author, isbn, status) VALUES (?, ?, ?, ?)', 
                       (title, author, isbn, 'Available'))
        conn.commit()
        return redirect(url_for('books'))

    cursor.execute('SELECT * FROM books')
    all_books = cursor.fetchall()
    conn.close()
    return render_template('books.html', books=all_books)

if __name__ == '__main__':
    init_db()
    app.run(debug=True)