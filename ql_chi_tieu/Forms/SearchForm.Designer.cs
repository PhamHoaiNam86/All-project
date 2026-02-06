namespace QLChiTieu.Forms
{
    partial class SearchForm
    {
        private System.ComponentModel.IContainer components = null;
        private Label lblType;
        private Label lblCategory;
        private Label lblStartDate;
        private Label lblEndDate;
        private ComboBox cmbType;
        private ComboBox cmbCategory;
        private CheckBox chkDateRange;
        private DateTimePicker dtpStartDate;
        private DateTimePicker dtpEndDate;
        private Button btnSearch;
        private DataGridView dgvTransactions;
        private GroupBox groupBoxFilter;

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
            this.lblType = new Label();
            this.lblCategory = new Label();
            this.lblStartDate = new Label();
            this.lblEndDate = new Label();
            this.cmbType = new ComboBox();
            this.cmbCategory = new ComboBox();
            this.chkDateRange = new CheckBox();
            this.dtpStartDate = new DateTimePicker();
            this.dtpEndDate = new DateTimePicker();
            this.btnSearch = new Button();
            this.dgvTransactions = new DataGridView();
            this.groupBoxFilter = new GroupBox();
            ((System.ComponentModel.ISupportInitialize)(this.dgvTransactions)).BeginInit();
            this.groupBoxFilter.SuspendLayout();
            this.SuspendLayout();
            
            // groupBoxFilter
            this.groupBoxFilter.Controls.Add(this.lblType);
            this.groupBoxFilter.Controls.Add(this.lblCategory);
            this.groupBoxFilter.Controls.Add(this.lblStartDate);
            this.groupBoxFilter.Controls.Add(this.lblEndDate);
            this.groupBoxFilter.Controls.Add(this.cmbType);
            this.groupBoxFilter.Controls.Add(this.cmbCategory);
            this.groupBoxFilter.Controls.Add(this.chkDateRange);
            this.groupBoxFilter.Controls.Add(this.dtpStartDate);
            this.groupBoxFilter.Controls.Add(this.dtpEndDate);
            this.groupBoxFilter.Controls.Add(this.btnSearch);
            this.groupBoxFilter.Location = new Point(20, 20);
            this.groupBoxFilter.Name = "groupBoxFilter";
            this.groupBoxFilter.Size = new Size(600, 150);
            this.groupBoxFilter.TabIndex = 0;
            this.groupBoxFilter.TabStop = false;
            this.groupBoxFilter.Text = "Bộ lọc tìm kiếm";
            
            // lblType
            this.lblType.AutoSize = true;
            this.lblType.Location = new Point(20, 30);
            this.lblType.Name = "lblType";
            this.lblType.Size = new Size(35, 15);
            this.lblType.Text = "Loại:";
            
            // cmbType
            this.cmbType.DropDownStyle = ComboBoxStyle.DropDownList;
            this.cmbType.FormattingEnabled = true;
            this.cmbType.Location = new Point(70, 27);
            this.cmbType.Name = "cmbType";
            this.cmbType.Size = new Size(150, 23);
            this.cmbType.TabIndex = 0;
            
            // lblCategory
            this.lblCategory.AutoSize = true;
            this.lblCategory.Location = new Point(240, 30);
            this.lblCategory.Name = "lblCategory";
            this.lblCategory.Size = new Size(70, 15);
            this.lblCategory.Text = "Danh mục:";
            
            // cmbCategory
            this.cmbCategory.DropDownStyle = ComboBoxStyle.DropDownList;
            this.cmbCategory.FormattingEnabled = true;
            this.cmbCategory.Location = new Point(320, 27);
            this.cmbCategory.Name = "cmbCategory";
            this.cmbCategory.Size = new Size(200, 23);
            this.cmbCategory.TabIndex = 1;
            
            // chkDateRange
            this.chkDateRange.AutoSize = true;
            this.chkDateRange.Location = new Point(20, 70);
            this.chkDateRange.Name = "chkDateRange";
            this.chkDateRange.Size = new Size(120, 19);
            this.chkDateRange.TabIndex = 2;
            this.chkDateRange.Text = "Lọc theo khoảng thời gian";
            this.chkDateRange.UseVisualStyleBackColor = true;
            this.chkDateRange.CheckedChanged += new EventHandler(this.chkDateRange_CheckedChanged);
            
            // lblStartDate
            this.lblStartDate.AutoSize = true;
            this.lblStartDate.Location = new Point(20, 100);
            this.lblStartDate.Name = "lblStartDate";
            this.lblStartDate.Size = new Size(60, 15);
            this.lblStartDate.Text = "Từ ngày:";
            
            // dtpStartDate
            this.dtpStartDate.Format = DateTimePickerFormat.Short;
            this.dtpStartDate.Location = new Point(90, 97);
            this.dtpStartDate.Name = "dtpStartDate";
            this.dtpStartDate.Size = new Size(150, 23);
            this.dtpStartDate.TabIndex = 3;
            
            // lblEndDate
            this.lblEndDate.AutoSize = true;
            this.lblEndDate.Location = new Point(260, 100);
            this.lblEndDate.Name = "lblEndDate";
            this.lblEndDate.Size = new Size(70, 15);
            this.lblEndDate.Text = "Đến ngày:";
            
            // dtpEndDate
            this.dtpEndDate.Format = DateTimePickerFormat.Short;
            this.dtpEndDate.Location = new Point(340, 97);
            this.dtpEndDate.Name = "dtpEndDate";
            this.dtpEndDate.Size = new Size(150, 23);
            this.dtpEndDate.TabIndex = 4;
            
            // btnSearch
            this.btnSearch.Location = new Point(510, 27);
            this.btnSearch.Name = "btnSearch";
            this.btnSearch.Size = new Size(80, 30);
            this.btnSearch.TabIndex = 5;
            this.btnSearch.Text = "Tìm kiếm";
            this.btnSearch.UseVisualStyleBackColor = true;
            this.btnSearch.Click += new EventHandler(this.btnSearch_Click);
            
            // dgvTransactions
            this.dgvTransactions.AllowUserToAddRows = false;
            this.dgvTransactions.AutoSizeColumnsMode = DataGridViewAutoSizeColumnsMode.Fill;
            this.dgvTransactions.ColumnHeadersHeightSizeMode = DataGridViewColumnHeadersHeightSizeMode.AutoSize;
            this.dgvTransactions.Location = new Point(20, 180);
            this.dgvTransactions.Name = "dgvTransactions";
            this.dgvTransactions.ReadOnly = true;
            this.dgvTransactions.Size = new Size(600, 300);
            this.dgvTransactions.TabIndex = 1;
            
            // SearchForm
            this.AutoScaleDimensions = new SizeF(7F, 15F);
            this.AutoScaleMode = AutoScaleMode.Font;
            this.ClientSize = new Size(640, 500);
            this.Controls.Add(this.groupBoxFilter);
            this.Controls.Add(this.dgvTransactions);
            this.FormBorderStyle = FormBorderStyle.FixedDialog;
            this.MaximizeBox = false;
            this.Name = "SearchForm";
            this.StartPosition = FormStartPosition.CenterScreen;
            this.Text = "Tìm kiếm & Lọc dữ liệu";
            this.Load += new EventHandler(this.SearchForm_Load);
            ((System.ComponentModel.ISupportInitialize)(this.dgvTransactions)).EndInit();
            this.groupBoxFilter.ResumeLayout(false);
            this.groupBoxFilter.PerformLayout();
            this.ResumeLayout(false);
        }
    }
}




