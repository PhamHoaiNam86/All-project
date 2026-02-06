namespace QLChiTieu.Forms
{
    partial class MainForm
    {
        private System.ComponentModel.IContainer components = null;
        private Label lblWelcome;
        private Label lblTotalThu;
        private Label lblTotalChi;
        private Label lblBalance;
        private Label lblTotalThuLabel;
        private Label lblTotalChiLabel;
        private Label lblBalanceLabel;
        private Button btnQuanLyDanhMuc;
        private Button btnNhapThuChi;
        private Button btnThongKe;
        private Button btnTimKiem;
        private Button btnDangXuat;
        private Panel panelDashboard;

        protected override void Dispose(bool disposing)
        {
            if (disposing && (components != null))
            {
                components.Dispose();
            }
            base.Dispose(disposing);
        }

        private void InitializeComponent()
        {
            this.lblWelcome = new Label();
            this.lblTotalThu = new Label();
            this.lblTotalChi = new Label();
            this.lblBalance = new Label();
            this.lblTotalThuLabel = new Label();
            this.lblTotalChiLabel = new Label();
            this.lblBalanceLabel = new Label();
            this.btnQuanLyDanhMuc = new Button();
            this.btnNhapThuChi = new Button();
            this.btnThongKe = new Button();
            this.btnTimKiem = new Button();
            this.btnDangXuat = new Button();
            this.panelDashboard = new Panel();
            this.panelDashboard.SuspendLayout();
            this.SuspendLayout();
            
            // lblWelcome
            this.lblWelcome.AutoSize = true;
            this.lblWelcome.Font = new Font("Microsoft Sans Serif", 14F, FontStyle.Bold);
            this.lblWelcome.Location = new Point(20, 20);
            this.lblWelcome.Name = "lblWelcome";
            this.lblWelcome.Size = new Size(200, 24);
            this.lblWelcome.Text = "Xin chào!";
            
            // panelDashboard
            this.panelDashboard.BorderStyle = BorderStyle.FixedSingle;
            this.panelDashboard.Controls.Add(this.lblTotalThuLabel);
            this.panelDashboard.Controls.Add(this.lblTotalChiLabel);
            this.panelDashboard.Controls.Add(this.lblBalanceLabel);
            this.panelDashboard.Controls.Add(this.lblTotalThu);
            this.panelDashboard.Controls.Add(this.lblTotalChi);
            this.panelDashboard.Controls.Add(this.lblBalance);
            this.panelDashboard.Location = new Point(20, 60);
            this.panelDashboard.Name = "panelDashboard";
            this.panelDashboard.Size = new Size(600, 120);
            
            // lblTotalThuLabel
            this.lblTotalThuLabel.AutoSize = true;
            this.lblTotalThuLabel.Font = new Font("Microsoft Sans Serif", 10F);
            this.lblTotalThuLabel.Location = new Point(20, 20);
            this.lblTotalThuLabel.Name = "lblTotalThuLabel";
            this.lblTotalThuLabel.Size = new Size(100, 17);
            this.lblTotalThuLabel.Text = "Tổng thu tháng:";
            
            // lblTotalChiLabel
            this.lblTotalChiLabel.AutoSize = true;
            this.lblTotalChiLabel.Font = new Font("Microsoft Sans Serif", 10F);
            this.lblTotalChiLabel.Location = new Point(220, 20);
            this.lblTotalChiLabel.Name = "lblTotalChiLabel";
            this.lblTotalChiLabel.Size = new Size(100, 17);
            this.lblTotalChiLabel.Text = "Tổng chi tháng:";
            
            // lblBalanceLabel
            this.lblBalanceLabel.AutoSize = true;
            this.lblBalanceLabel.Font = new Font("Microsoft Sans Serif", 10F);
            this.lblBalanceLabel.Location = new Point(420, 20);
            this.lblBalanceLabel.Name = "lblBalanceLabel";
            this.lblBalanceLabel.Size = new Size(80, 17);
            this.lblBalanceLabel.Text = "Số dư:";
            
            // lblTotalThu
            this.lblTotalThu.AutoSize = true;
            this.lblTotalThu.Font = new Font("Microsoft Sans Serif", 14F, FontStyle.Bold);
            this.lblTotalThu.ForeColor = Color.Green;
            this.lblTotalThu.Location = new Point(20, 50);
            this.lblTotalThu.Name = "lblTotalThu";
            this.lblTotalThu.Size = new Size(50, 24);
            this.lblTotalThu.Text = "0 đ";
            
            // lblTotalChi
            this.lblTotalChi.AutoSize = true;
            this.lblTotalChi.Font = new Font("Microsoft Sans Serif", 14F, FontStyle.Bold);
            this.lblTotalChi.ForeColor = Color.Red;
            this.lblTotalChi.Location = new Point(220, 50);
            this.lblTotalChi.Name = "lblTotalChi";
            this.lblTotalChi.Size = new Size(50, 24);
            this.lblTotalChi.Text = "0 đ";
            
            // lblBalance
            this.lblBalance.AutoSize = true;
            this.lblBalance.Font = new Font("Microsoft Sans Serif", 14F, FontStyle.Bold);
            this.lblBalance.Location = new Point(420, 50);
            this.lblBalance.Name = "lblBalance";
            this.lblBalance.Size = new Size(50, 24);
            this.lblBalance.Text = "0 đ";
            
            // btnQuanLyDanhMuc
            this.btnQuanLyDanhMuc.Font = new Font("Microsoft Sans Serif", 10F);
            this.btnQuanLyDanhMuc.Location = new Point(20, 200);
            this.btnQuanLyDanhMuc.Name = "btnQuanLyDanhMuc";
            this.btnQuanLyDanhMuc.Size = new Size(140, 50);
            this.btnQuanLyDanhMuc.TabIndex = 0;
            this.btnQuanLyDanhMuc.Text = "Quản lý Danh mục";
            this.btnQuanLyDanhMuc.UseVisualStyleBackColor = true;
            this.btnQuanLyDanhMuc.Click += new EventHandler(this.btnQuanLyDanhMuc_Click);
            
            // btnNhapThuChi
            this.btnNhapThuChi.Font = new Font("Microsoft Sans Serif", 10F);
            this.btnNhapThuChi.Location = new Point(180, 200);
            this.btnNhapThuChi.Name = "btnNhapThuChi";
            this.btnNhapThuChi.Size = new Size(140, 50);
            this.btnNhapThuChi.TabIndex = 1;
            this.btnNhapThuChi.Text = "Nhập Thu/Chi";
            this.btnNhapThuChi.UseVisualStyleBackColor = true;
            this.btnNhapThuChi.Click += new EventHandler(this.btnNhapThuChi_Click);
            
            // btnThongKe
            this.btnThongKe.Font = new Font("Microsoft Sans Serif", 10F);
            this.btnThongKe.Location = new Point(340, 200);
            this.btnThongKe.Name = "btnThongKe";
            this.btnThongKe.Size = new Size(140, 50);
            this.btnThongKe.TabIndex = 2;
            this.btnThongKe.Text = "Thống kê";
            this.btnThongKe.UseVisualStyleBackColor = true;
            this.btnThongKe.Click += new EventHandler(this.btnThongKe_Click);
            
            // btnTimKiem
            this.btnTimKiem.Font = new Font("Microsoft Sans Serif", 10F);
            this.btnTimKiem.Location = new Point(500, 200);
            this.btnTimKiem.Name = "btnTimKiem";
            this.btnTimKiem.Size = new Size(140, 50);
            this.btnTimKiem.TabIndex = 3;
            this.btnTimKiem.Text = "Tìm kiếm & Lọc";
            this.btnTimKiem.UseVisualStyleBackColor = true;
            this.btnTimKiem.Click += new EventHandler(this.btnTimKiem_Click);
            
            // btnDangXuat
            this.btnDangXuat.Font = new Font("Microsoft Sans Serif", 9F);
            this.btnDangXuat.Location = new Point(500, 270);
            this.btnDangXuat.Name = "btnDangXuat";
            this.btnDangXuat.Size = new Size(140, 35);
            this.btnDangXuat.TabIndex = 4;
            this.btnDangXuat.Text = "Đăng xuất";
            this.btnDangXuat.UseVisualStyleBackColor = true;
            this.btnDangXuat.Click += new EventHandler(this.btnDangXuat_Click);
            
            // MainForm
            this.AutoScaleDimensions = new SizeF(7F, 15F);
            this.AutoScaleMode = AutoScaleMode.Font;
            this.ClientSize = new Size(660, 320);
            this.Controls.Add(this.lblWelcome);
            this.Controls.Add(this.panelDashboard);
            this.Controls.Add(this.btnQuanLyDanhMuc);
            this.Controls.Add(this.btnNhapThuChi);
            this.Controls.Add(this.btnThongKe);
            this.Controls.Add(this.btnTimKiem);
            this.Controls.Add(this.btnDangXuat);
            this.FormBorderStyle = FormBorderStyle.FixedDialog;
            this.MaximizeBox = false;
            this.Name = "MainForm";
            this.StartPosition = FormStartPosition.CenterScreen;
            this.Text = "Quản lý Chi tiêu - Dashboard";
            this.panelDashboard.ResumeLayout(false);
            this.panelDashboard.PerformLayout();
            this.ResumeLayout(false);
            this.PerformLayout();
        }
    }
}




