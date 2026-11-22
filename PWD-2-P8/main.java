//no 1
// class Mobil {
//     String merk;
    
//     void jalan() {
//         System.out.println("Mobil " + merk + " sedang berjalan.");
//     }
// }

// public class main {
//     public static void main(String[] args) {
//         Mobil mobilSaya = new Mobil(); 
//         mobilSaya.merk = "Toyota";
//         mobilSaya.jalan();
//     }
// }

//no 2
// import java.util.Scanner;
// public class main {
//     static double hitungKeliling(double panjang, double lebar) {
//         return 2 * (panjang + lebar);
//     }

//     public static void main(String[] args) {
//         Scanner input = new Scanner(System.in);
        
//         System.out.print("Masukkan panjang: ");
//         double p = input.nextDouble();
        
//         System.out.print("Masukkan lebar: ");
//         double l = input.nextDouble();
        
//         double keliling = hitungKeliling(p, l);
//         System.out.println("Keliling Persegi Panjang = " + keliling);
        
//         input.close();
//     }
// }

//no 3
// import java.util.Scanner;

// public class main {
//     static int tebakLahir(int bulan, int tanggal) {
//         int hasil = (((((bulan * 5) + 6) * 4) + 9) * 5) + tanggal - 165;
//         return hasil;
//     }

//     public static void main(String[] args) {
//         Scanner input = new Scanner(System.in);
        
//         System.out.print("Masukkan angka bulan lahir (1-12): ");
//         int bulan = input.nextInt();
        
//         System.out.print("Masukkan tanggal lahir (1-31): ");
//         int tanggal = input.nextInt();
        
//         System.out.println("Hasil akhir = " + tebakLahir(bulan, tanggal));
        
//         input.close();
//     }
// }

//no 4
// class SumpahPemuda {
//     String kalimatPembuka;

//     public SumpahPemuda() {
//         kalimatPembuka = "Kami putra dan putri Indonesia";
//     }

//     public void tampilkanSumpah() {
//         System.out.println("1. " + kalimatPembuka + ", mengaku bertumpah darah yang satu, tanah air Indonesia.");
//         System.out.println("2. " + kalimatPembuka + ", mengaku berbangsa yang satu, bangsa Indonesia.");
//         System.out.println("3. " + kalimatPembuka + ", menjunjung bahasa persatuan, bahasa Indonesia.");
//     }
// }

// public class main {
//     public static void main(String[] args) {
//         SumpahPemuda sp = new SumpahPemuda();
//         sp.tampilkanSumpah();
//     }
// }

//no 5
// public class main {
//     // Method rekursif
//     static int faktorial(int n) {
//         if (n == 1 || n == 0) {
//             return 1; // Base case (kondisi berhenti)
//         } else {
//             return n * faktorial(n - 1); // Memanggil dirinya sendiri
//         }
//     }

//     public static void main(String[] args) {
//         int angka = 5;
//         System.out.println("Faktorial dari " + angka + " adalah: " + faktorial(angka));
//     }
// }

//no 6
// // Superclass
// class Civitas {
//     String nama;
//     String status;

//     public Civitas(String nama, String status) {
//         this.nama = nama;
//         this.status = status;
//     }

//     public void info() {
//         System.out.println("Nama   : " + nama);
//         System.out.println("Status : " + status + " (Civitas Akademika Fakultas Teknik)");
//         System.out.println("-------------------------------------------------");
//     }
// }

// // Subclass 1
// class Dosen extends Civitas {
//     public Dosen(String nama) {
//         super(nama, "Dosen");
//     }
// }

// // Subclass 2
// class Mahasiswa extends Civitas {
//     public Mahasiswa(String nama) {
//         super(nama, "Mahasiswa");
//     }
// }

// // Subclass 3
// class Staff extends Civitas {
//     public Staff(String nama) {
//         super(nama, "Staff");
//     }
// }

// public class main {
//     public static void main(String[] args) {
//         Dosen dsn = new Dosen("Dr. Budi Santoso, M.T.");
//         Mahasiswa mhs = new Mahasiswa("Nabil Salman");
//         Staff stf = new Staff("Siti Aminah, S.Kom.");

//         dsn.info();
//         mhs.info();
//         stf.info();
//     }
// }

//no 7
import java.util.Scanner;

class DataMahasiswa {
    String nama;
    String npm;
    String kelas;

    // Method dengan kata kunci 'this'
    public void setData(String nama, String npm, String kelas) {
        this.nama = nama;   // this.nama = atribut kelas, nama = parameter
        this.npm = npm;
        this.kelas = kelas;
    }

    public void tampilData() {
        System.out.println("\n--- Data Mahasiswa ---");
        System.out.println("Nama  : " + this.nama);
        System.out.println("NPM   : " + this.npm);
        System.out.println("Kelas : " + this.kelas);
    }
}

public class main {
    public static void main(String[] args) {
        Scanner input = new Scanner(System.in);
        DataMahasiswa mhs = new DataMahasiswa();

        System.out.print("Masukkan Nama  : ");
        String nama = input.nextLine();

        System.out.print("Masukkan NPM   : ");
        String npm = input.nextLine();

        System.out.print("Masukkan Kelas : ");
        String kelas = input.nextLine();

        mhs.setData(nama, npm, kelas);
        mhs.tampilData();
    }
}