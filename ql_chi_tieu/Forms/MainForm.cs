using QLChiTieu.Forms;
using QLChiTieu.Models;
using QLChiTieu.Helpers;

namespace QLChiTieu.Forms
{
    public partial class MainForm : Form
    {
        public User CurrentUser { get; set; }

        public MainForm(User user)
        {
            InitializeComponent();
            CurrentUser = user;
            lblWelcome.Text = $"Xin chào, {user.FullName}!";
            LoadDashboard();
        }

        private void LoadDashboard()
        {
            DateTime today = DateTime.Today;
            DateTime monthStart = new DateTime(today.Year, today.Month, 1);
            DateTime monthEnd = monthStart.AddMonths(1).AddDays(-1);

            decimal totalThu = DatabaseHelper.GetTotalByType(CurrentUser.UserId, "Thu", monthStart, monthEnd);
            decimal totalChi = DatabaseHelper.GetTotalByType(CurrentUser.UserId, "Chi", monthStart, monthEnd);
            decimal balance = totalThu - totalChi;

            lblTotalThu.Text = totalThu.ToString("N0") + " đ";
            lblTotalChi.Text = totalChi.ToString("N0") + " đ";
            lblBalance.Text = balance.ToString("N0") + " đ";
            lblBalance.ForeColor = balance >= 0 ? Color.Green : Color.Red;
        }

        private void btnQuanLyDanhMuc_Click(object sender, EventArgs e)
        {
            CategoryForm categoryForm = new CategoryForm(CurrentUser);
            categoryForm.ShowDialog();
        }

        private void btnNhapThuChi_Click(object sender, EventArgs e)
        {
            TransactionForm transactionForm = new TransactionForm(CurrentUser);
            transactionForm.ShowDialog();
            LoadDashboard();
        }

        private void btnThongKe_Click(object sender, EventArgs e)
        {
            StatisticsForm statisticsForm = new StatisticsForm(CurrentUser);
            statisticsForm.ShowDialog();
        }

        private void btnTimKiem_Click(object sender, EventArgs e)
        {
            SearchForm searchForm = new SearchForm(CurrentUser);
            searchForm.ShowDialog();
        }

        private void btnDangXuat_Click(object sender, EventArgs e)
        {
            this.Close();
        }
    }
}




