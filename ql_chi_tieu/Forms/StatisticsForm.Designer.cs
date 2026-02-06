namespace QLChiTieu.Forms
{
    partial class StatisticsForm
    {
        private System.ComponentModel.IContainer components = null;
        private Label lblStartDate;
        private Label lblEndDate;
        private Label lblTotalThu;
        private Label lblTotalChi;
        private Label lblBalance;
        private Label lblTotalThuLabel;
        private Label lblTotalChiLabel;
        private Label lblBalanceLabel;
        private DateTimePicker dtpStartDate;
        private DateTimePicker dtpEndDate;
        private Button btnRefresh;
        private DataGridView dgvStatistics;
        private Panel panelSummary;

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
            this.lblStartDate = new Label();
            this.lblEndDate = new Label();
            this.lblTotalThu = new Label();
            this.lblTotalChi = new Label();
            this.lblBalance = new Label();
            this.lblTotalThuLabel = new Label();
            this.lblTotalChiLabel = new Label();
            this.lblBalanceLabel = new Label();
            this.dtpStartDate = new DateTimePicker();
            this.dtpEndDate = new DateTimePicker();
            this.btnRefresh = new Button();
            this.dgvStatistics = new DataGridView();
            this.panelSummary = new Panel();
            ((System.ComponentModel.ISupportInitialize)(this.dgvStatistics)).BeginInit();
            this.panelSummary.SuspendLayout();
            this.SuspendLayout();
            
            // lblStartDate
            this.lblStartDate.AutoSize = true;
            this.lblStartDate.Location = new Point(20, 25);
            this.lblStartDate.Name = "lblStartDate";
            this.lblStartDate.Size = new Size(60, 15);
            this.lblStartDate.Text = "Từ ngày:";
            
            // lblEndDate
            this.lblEndDate.AutoSize = true;
            this.lblEndDate.Location = new Point(250, 25);
            this.lblEndDate.Name = "lblEndDate";
            this.lblEndDate.Size = new Size(70, 15);
            this.lblEndDate.Text = "Đến ngày:";
            
            // dtpStartDate
            this.dtpStartDate.Format = DateTimePickerFormat.Short;
            this.dtpStartDate.Location = new Point(90, 22);
            this.dtpStartDate.Name = "dtpStartDate";
            this.dtpStartDate.Size = new Size(150, 23);
            this.dtpStartDate.TabIndex = 0;
            
            // dtpEndDate
            this.dtpEndDate.Format = DateTimePickerFormat.Short;
            this.dtpEndDate.Location = new Point(330, 22);
            this.dtpEndDate.Name = "dtpEndDate";
            this.dtpEndDate.Size = new Size(150, 23);
            this.dtpEndDate.TabIndex = 1;
            
            // btnRefresh
            this.btnRefresh.Location = new Point(500, 20);
            this.btnRefresh.Name = "btnRefresh";
            this.btnRefresh.Size = new Size(80, 30);
            this.btnRefresh.TabIndex = 2;
            this.btnRefresh.Text = "Làm mới";
            this.btnRefresh.UseVisualStyleBackColor = true;
            this.btnRefresh.Click += new EventHandler(this.btnRefresh_Click);
            
            // panelSummary
            this.panelSummary.BorderStyle = BorderStyle.FixedSingle;
            this.panelSummary.Controls.Add(this.lblTotalThuLabel);
            this.panelSummary.Controls.Add(this.lblTotalChiLabel);
            this.panelSummary.Controls.Add(this.lblBalanceLabel);
            this.panelSummary.Controls.Add(this.lblTotalThu);
            this.panelSummary.Controls.Add(this.lblTotalChi);
            this.panelSummary.Controls.Add(this.lblBalance);
            this.panelSummary.Location = new Point(20, 60);
            this.panelSummary.Name = "panelSummary";
            this.panelSummary.Size = new Size(560, 80);
            
            // lblTotalThuLabel
            this.lblTotalThuLabel.AutoSize = true;
            this.lblTotalThuLabel.Font = new Font("Microsoft Sans Serif", 10F);
            this.lblTotalThuLabel.Location = new Point(20, 15);
            this.lblTotalThuLabel.Name = "lblTotalThuLabel";
            this.lblTotalThuLabel.Size = new Size(60, 17);
            this.lblTotalThuLabel.Text = "Tổng thu:";
            
            // lblTotalChiLabel
            this.lblTotalChiLabel.AutoSize = true;
            this.lblTotalChiLabel.Font = new Font("Microsoft Sans Serif", 10F);
            this.lblTotalChiLabel.Location = new Point(200, 15);
            this.lblTotalChiLabel.Name = "lblTotalChiLabel";
            this.lblTotalChiLabel.Size = new Size(60, 17);
            this.lblTotalChiLabel.Text = "Tổng chi:";
            
            // lblBalanceLabel
            this.lblBalanceLabel.AutoSize = true;
            this.lblBalanceLabel.Font = new Font("Microsoft Sans Serif", 10F);
            this.lblBalanceLabel.Location = new Point(380, 15);
            this.lblBalanceLabel.Name = "lblBalanceLabel";
            this.lblBalanceLabel.Size = new Size(50, 17);
            this.lblBalanceLabel.Text = "Số dư:";
            
            // lblTotalThu
            this.lblTotalThu.AutoSize = true;
            this.lblTotalThu.Font = new Font("Microsoft Sans Serif", 12F, FontStyle.Bold);
            this.lblTotalThu.ForeColor = Color.Green;
            this.lblTotalThu.Location = new Point(20, 45);
            this.lblTotalThu.Name = "lblTotalThu";
            this.lblTotalThu.Size = new Size(40, 20);
            this.lblTotalThu.Text = "0 đ";
            
            // lblTotalChi
            this.lblTotalChi.AutoSize = true;
            this.lblTotalChi.Font = new Font("Microsoft Sans Serif", 12F, FontStyle.Bold);
            this.lblTotalChi.ForeColor = Color.Red;
            this.lblTotalChi.Location = new Point(200, 45);
            this.lblTotalChi.Name = "lblTotalChi";
            this.lblTotalChi.Size = new Size(40, 20);
            this.lblTotalChi.Text = "0 đ";
            
            // lblBalance
            this.lblBalance.AutoSize = true;
            this.lblBalance.Font = new Font("Microsoft Sans Serif", 12F, FontStyle.Bold);
            this.lblBalance.Location = new Point(380, 45);
            this.lblBalance.Name = "lblBalance";
            this.lblBalance.Size = new Size(40, 20);
            this.lblBalance.Text = "0 đ";
            
            // dgvStatistics
            this.dgvStatistics.AllowUserToAddRows = false;
            this.dgvStatistics.AutoSizeColumnsMode = DataGridViewAutoSizeColumnsMode.Fill;
            this.dgvStatistics.ColumnHeadersHeightSizeMode = DataGridViewColumnHeadersHeightSizeMode.AutoSize;
            this.dgvStatistics.Location = new Point(20, 150);
            this.dgvStatistics.Name = "dgvStatistics";
            this.dgvStatistics.ReadOnly = true;
            this.dgvStatistics.Size = new Size(560, 300);
            this.dgvStatistics.TabIndex = 3;
            
            // StatisticsForm
            this.AutoScaleDimensions = new SizeF(7F, 15F);
            this.AutoScaleMode = AutoScaleMode.Font;
            this.ClientSize = new Size(600, 470);
            this.Controls.Add(this.lblStartDate);
            this.Controls.Add(this.lblEndDate);
            this.Controls.Add(this.dtpStartDate);
            this.Controls.Add(this.dtpEndDate);
            this.Controls.Add(this.btnRefresh);
            this.Controls.Add(this.panelSummary);
            this.Controls.Add(this.dgvStatistics);
            this.FormBorderStyle = FormBorderStyle.FixedDialog;
            this.MaximizeBox = false;
            this.Name = "StatisticsForm";
            this.StartPosition = FormStartPosition.CenterScreen;
            this.Text = "Thống kê và Báo cáo";
            this.Load += new EventHandler(this.StatisticsForm_Load);
            ((System.ComponentModel.ISupportInitialize)(this.dgvStatistics)).EndInit();
            this.panelSummary.ResumeLayout(false);
            this.panelSummary.PerformLayout();
            this.ResumeLayout(false);
            this.PerformLayout();
        }
    }
}




