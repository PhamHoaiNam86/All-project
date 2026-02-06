using QLChiTieu.Models;
using QLChiTieu.Helpers;
using System.Data;

namespace QLChiTieu.Forms
{
    public partial class StatisticsForm : Form
    {
        private User currentUser;

        public StatisticsForm(User user)
        {
            InitializeComponent();
            currentUser = user;
            LoadStatistics();
        }

        private void LoadStatistics()
        {
            DateTime startDate = dtpStartDate.Value;
            DateTime endDate = dtpEndDate.Value.AddDays(1).AddSeconds(-1); // Đến cuối ngày

            // Tổng thu/chi theo khoảng thời gian
            decimal totalThu = DatabaseHelper.GetTotalByType(currentUser.UserId, "Thu", startDate, endDate);
            decimal totalChi = DatabaseHelper.GetTotalByType(currentUser.UserId, "Chi", startDate, endDate);
            decimal balance = totalThu - totalChi;

            lblTotalThu.Text = totalThu.ToString("N0") + " đ";
            lblTotalChi.Text = totalChi.ToString("N0") + " đ";
            lblBalance.Text = balance.ToString("N0") + " đ";
            lblBalance.ForeColor = balance >= 0 ? Color.Green : Color.Red;

            // Thống kê theo danh mục
            DataTable dt = DatabaseHelper.GetStatisticsByCategory(currentUser.UserId, startDate, endDate);
            dgvStatistics.DataSource = dt;
            
            if (dt.Columns.Count > 0)
            {
                dgvStatistics.Columns["CategoryName"].HeaderText = "Danh mục";
                dgvStatistics.Columns["CategoryType"].HeaderText = "Loại";
                dgvStatistics.Columns["TotalThu"].HeaderText = "Tổng thu";
                dgvStatistics.Columns["TotalChi"].HeaderText = "Tổng chi";
                
                if (dgvStatistics.Columns["TotalThu"] != null)
                    dgvStatistics.Columns["TotalThu"].DefaultCellStyle.Format = "N0";
                if (dgvStatistics.Columns["TotalChi"] != null)
                    dgvStatistics.Columns["TotalChi"].DefaultCellStyle.Format = "N0";
            }
        }

        private void btnRefresh_Click(object sender, EventArgs e)
        {
            LoadStatistics();
        }

        private void StatisticsForm_Load(object sender, EventArgs e)
        {
            dtpStartDate.Value = new DateTime(DateTime.Now.Year, DateTime.Now.Month, 1);
            dtpEndDate.Value = DateTime.Now;
        }
    }
}




