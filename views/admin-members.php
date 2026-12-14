<?php
if (!defined('ABSPATH')) {
    exit;
}

global $wpdb;
$table_types = $wpdb->prefix . 'dmr_member_types';
$all_member_types = $wpdb->get_results("SELECT * FROM $table_types ORDER BY id ASC");
?>
<div class="dmr-stage-header">
    <h2><?php echo esc_html(dmr_t('members')); ?></h2>
</div>

<div class="dmr-content-card">
    <div class="dmr-table-toolbar" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom:20px;">
        <!-- Left Filter Controls: Stacked Cards Matching Reference Image -->
        <div class="dmr-left-filters" style="display:flex; align-items:flex-end; gap:16px; flex-wrap:wrap;">
            <!-- Filter 1: Status Filter -->
            <div class="dmr-filter-card-field" style="display:flex; flex-direction:column; gap:6px;">
                <label for="dmr-member-status-filter" style="font-size:14px; font-weight:600; color:#334155; font-family:'Times New Roman', serif;"><?php echo esc_html(dmr_t('filter_by_status')); ?></label>
                <div style="position:relative; display:inline-block;">
                    <select id="dmr-member-status-filter" class="dmr-filter-select" onchange="filterMembersTable()" style="appearance:none; -webkit-appearance:none; border:1px solid #CBD5E1; border-radius:6px; padding:8px 36px 8px 14px; font-size:14px; background:#FFFFFF; color:#1E293B; outline:none; font-family:'Times New Roman', serif; min-width:140px; cursor:pointer; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                        <option value="" selected><?php echo esc_html(dmr_t('all_statuses')); ?></option>
                        <option value="approved"><?php echo esc_html(dmr_t('active')); ?></option>
                        <option value="pending"><?php echo esc_html(dmr_t('pending')); ?></option>
                        <option value="rejected"><?php echo esc_html(dmr_t('reject')); ?></option>
                    </select>
                    <span style="position:absolute; right:12px; top:50%; transform:translateY(-50%); pointer-events:none; color:#64748B; font-size:11px;">▼</span>
                </div>
            </div>

            <!-- Filter 2: Member Type Filter -->
            <div class="dmr-filter-card-field" style="display:flex; flex-direction:column; gap:6px;">
                <label for="dmr-member-type-filter" style="font-size:14px; font-weight:600; color:#334155; font-family:'Times New Roman', serif;"><?php echo esc_html(dmr_t('filter_by_member_type')); ?></label>
                <div style="position:relative; display:inline-block;">
                    <select id="dmr-member-type-filter" class="dmr-filter-select" onchange="filterMembersTable()" style="appearance:none; -webkit-appearance:none; border:1px solid #CBD5E1; border-radius:6px; padding:8px 36px 8px 14px; font-size:14px; background:#FFFFFF; color:#1E293B; outline:none; font-family:'Times New Roman', serif; min-width:140px; cursor:pointer; box-shadow:0 1px 2px rgba(0,0,0,0.04);">
                        <option value=""><?php echo esc_html(dmr_t('all_types')); ?></option>
                        <?php if (!empty($all_member_types)): ?>
                            <?php foreach ($all_member_types as $mt): ?>
                                <option value="<?php echo esc_attr($mt->type_name); ?>">
                                    <?php echo esc_html($mt->type_name); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                    <span style="position:absolute; right:12px; top:50%; transform:translateY(-50%); pointer-events:none; color:#64748B; font-size:11px;">▼</span>
                </div>
            </div>
        </div>

        <!-- Right Search Box -->
        <div class="dmr-search-box" style="margin-top:auto;">
            <div class="dmr-search-input-wrap">
                <span class="dmr-search-icon-inside" style="display:inline-flex; align-items:center; color:#6B7280;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </span>
                <input type="text" id="dmr-member-search-input" class="dmr-search-input" placeholder="<?php echo esc_attr(dmr_t('search_members')); ?>" onkeydown="if(event.key==='Enter'||event.keyCode===13){event.preventDefault(); filterMembersTable();}">
            </div>
            <button type="button" class="dmr-btn-search" onclick="filterMembersTable()"><?php echo esc_html(dmr_t('search')); ?></button>
        </div>
    </div>

    <div class="dmr-table-responsive">
        <table class="dmr-data-table" id="dmr-members-table">
            <thead>
                <tr>
                    <th style="width:60px;"><?php echo esc_html(dmr_t('si_no')); ?></th>
                    <th><?php echo esc_html(dmr_t('member_id')); ?></th>
                    <th><?php echo esc_html(dmr_t('first_name')); ?></th>
                    <th><?php echo esc_html(dmr_t('last_name')); ?></th>
                    <th><?php echo esc_html(dmr_t('email')); ?></th>
                    <th><?php echo esc_html(dmr_t('phone')); ?></th>
                    <th><?php echo esc_html(dmr_t('membership_type')); ?></th>
                    <th><?php echo esc_html(dmr_t('status')); ?></th>
                    <th style="width:140px;"><?php echo esc_html(dmr_t('action')); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($members)): ?>
                    <?php $si = 1; foreach ($members as $m): ?>
                        <tr id="member-row-<?php echo esc_attr($m->id); ?>">
                            <td><?php echo $si++; ?></td>
                            <td><strong style="color:#D32F2F; font-size:15px;"><?php echo esc_html($m->member_id_code); ?></strong></td>
                            <td><strong><?php echo esc_html($m->first_name); ?></strong></td>
                            <td><strong><?php echo esc_html($m->last_name ? $m->last_name : '-'); ?></strong></td>
                            <td><?php echo esc_html($m->email); ?></td>
                            <td><?php echo esc_html($m->phone ? $m->phone : '-'); ?></td>
                            <td><span class="dmr-badge-pill"><?php echo esc_html($m->type_name); ?></span></td>
                            <td><span class="dmr-status-badge dmr-status-approved"><?php echo esc_html(dmr_t('active')); ?></span></td>
                            <td>
                                <?php $fullName = trim($m->first_name . ' ' . $m->last_name); ?>
                                <div class="dmr-action-icons">
                                    <!-- Eye Icon (View Details via AJAX) -->
                                    <button type="button" class="dmr-icon-btn dmr-icon-view" title="View Details" onclick="viewMemberDetails(<?php echo esc_attr($m->id); ?>)">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                            <circle cx="12" cy="12" r="3"></circle>
                                        </svg>
                                    </button>

                                    <!-- Edit Icon (Edit Member via AJAX) -->
                                    <button type="button" class="dmr-icon-btn dmr-icon-edit" title="Edit Member" onclick="openEditMemberModal(<?php echo esc_attr($m->id); ?>)">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                                        </svg>
                                    </button>

                                    <!-- Delete Icon (Delete Member) -->
                                    <button type="button" class="dmr-icon-btn dmr-icon-delete" title="Delete Member" onclick="askDeleteMember(<?php echo esc_attr($m->id); ?>, '<?php echo esc_js($fullName); ?>')">
                                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                            <line x1="10" y1="11" x2="10" y2="17"></line>
                                            <line x1="14" y1="11" x2="14" y2="17"></line>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align:center; padding:30px; color:#6B7280;"><?php echo esc_html(dmr_t('no_members_found')); ?></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Table Footer with Pagination info -->
    <div class="dmr-table-footer">
        <div>
            <?php 
            $count_mem = !empty($members) ? count($members) : 0;
            printf(esc_html(dmr_t('showing_entries')), $count_mem ? 1 : 0, $count_mem, $count_mem); 
            ?> 
            &nbsp;&nbsp; <?php echo esc_html(dmr_t('show')); ?>: 
            <select style="border:1px solid #D1D5DB; border-radius:4px; padding:2px 6px;">
                <option>10</option>
                <option>25</option>
                <option>50</option>
            </select>
        </div>
        <div class="dmr-pagination">
            <button class="dmr-page-btn" disabled><?php echo esc_html(dmr_t('previous')); ?></button>
            <button class="dmr-page-btn active">1</button>
            <button class="dmr-page-btn" disabled><?php echo esc_html(dmr_t('next')); ?></button>
        </div>
    </div>
</div>

<!-- Modal 1: View Member Details -->
<div id="dmrViewMemberModal" class="dmr-modal-backdrop dmr-details-backdrop" style="display:none;">
    <div class="dmr-modal-box dmr-details-modal">
        <button type="button" class="dmr-dm-x" onclick="closeViewMemberModal()" aria-label="<?php echo esc_attr(dmr_t('close')); ?>">&times;</button>
        <h2 class="dmr-dm-title"><span><?php echo esc_html(dmr_t('member_details')); ?></span></h2>
        <div class="dmr-dm-body"></div>
        <div class="dmr-dm-footer">
            <button type="button" class="dmr-btn dmr-btn-primary" onclick="closeViewMemberModal()"><?php echo esc_html(dmr_t('close')); ?></button>
        </div>
    </div>
</div>

<!-- Modal 2: Edit Member -->
<div id="dmrEditMemberModal" class="dmr-modal-backdrop dmr-details-backdrop" style="display:none;">
    <form id="dmr-edit-member-form" class="dmr-modal-box dmr-details-modal" autocomplete="off">
        <button type="button" class="dmr-dm-x" onclick="closeEditMemberModal()" aria-label="<?php echo esc_attr(dmr_t('close')); ?>">&times;</button>
        <h2 class="dmr-dm-title"><span><?php echo esc_html(dmr_t('edit_member')); ?></span></h2>
        <input type="hidden" id="edit-mem-id" name="id">
        <div class="dmr-dm-body" id="dmr-edit-member-body"></div>
        <div class="dmr-dm-footer">
            <button type="button" class="dmr-btn dmr-btn-outline" onclick="closeEditMemberModal()"><?php echo esc_html(dmr_t('cancel')); ?></button>
            <button type="submit" class="dmr-btn dmr-btn-primary" id="saveMemberBtn"><?php echo esc_html(dmr_t('save_changes')); ?></button>
        </div>
    </form>
</div>

<!-- Modal 3: Delete Member Confirmation -->
<div id="dmrDeleteMemberModal" class="dmr-modal-backdrop" style="display:none;">
    <div class="dmr-modal-box" style="max-width: 440px; text-align: center; padding: 30px;">
        <div style="width: 56px; height: 56px; border-radius: 50%; background: #FEE2E2; color: #DC2626; display: flex; align-items: center; justify-content: center; margin: 0 auto 18px auto;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="3 6 5 6 21 6"></polyline>
                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                <line x1="10" y1="11" x2="10" y2="17"></line>
                <line x1="14" y1="11" x2="14" y2="17"></line>
            </svg>
        </div>
        <h3 style="margin: 0 0 10px 0; font-size: 20px; font-weight: 700; color: #1F2937;"><?php echo esc_html(dmr_t('delete_member_q')); ?></h3>
        <p style="color: #6B7280; font-size: 14px; margin: 0 0 24px 0; line-height: 1.5;">
            Are you sure you want to permanently delete member <strong id="delete-member-name" style="color: #111827;"></strong>? This action cannot be undone.
        </p>
        <div style="display: flex; justify-content: center; gap: 12px;">
            <button type="button" class="dmr-btn dmr-btn-outline" onclick="closeDeleteMemberModal()"><?php echo esc_html(dmr_t('cancel')); ?></button>
            <button type="button" class="dmr-btn dmr-btn-danger" id="confirmDeleteMemberBtn"><?php echo esc_html(dmr_t('yes_delete_permanently')); ?></button>
        </div>
    </div>
</div>
