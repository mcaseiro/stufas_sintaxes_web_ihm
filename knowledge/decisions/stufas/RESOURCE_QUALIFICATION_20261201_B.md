---
protocol: CC-KEP
protocol_version: 0.1.0
document_id: STUFAS-WEB-RESOURCE_QUALIFICATION
category: decisions
context_label: stufas
subject: RESOURCE_QUALIFICATION
revision: 2
status: draft
created_at: "2026-12-01T05:20:45.397679+00:00"
source: "STF-00-A2-B reviewed developer compiler evidence and canonical snapshots"
relations: [STUFAS-INTEGRATION-THREE-REPOSITORY-CONTRACT]
---

# A2-B decision
Preserve accepted firmware; retain historical gap and schedule debug watermark implementation/qualification in STF-02.

# Web schema reconciliation

41 historical migration sources are declarations, not executed schema. Preserve Laravel 5.8/Mix/Vue2 historical assets and locks; no execution. 63 alerts (5 critical,29 high,24 moderate,5 low) unresolved; exact IDs unknown; supported locked dependencies/SBOM/security before operation. Mapping plan: vger_4bcprotocol/types -> shared canonical registry projection pinned to AVR; modules/types, sensors/actuators and joins -> shared inventory/capabilities and stable instance identities; users/roles/permissions and joins -> Web RBAC; sampling/sensor/actuator samples -> Core telemetry and quality; reports -> read models; command/rule/audit -> Core events plus Web admin audit. Verify actual keys/FK/units/retention/indexes before SQL; no final tables/grants yet. Web sole Python runner and release lock pins Core commit/global ordered hashes; no copied SQL or active Laravel migrations. DBA exact host/TLS, independent credentials, table GRANT/REVOKE/SHOW GRANTS, negative probes, no runtime DDL/cross-owner writes, append-only audit, rotation. Approved flat square Metro IHM, no decorative borders/shadows, accessible focus, pt_BR UI. Show hex IDs, human names, mock vs measured, freshness, durable vs volatile, uncertain/recovery. Authenticated Core API only. No PHP/JS/SQL changes.

Developer: apply exact A2-B overlays on accepted A2-A bases, verify tests/KB/shared hashes and run make avr-evidence-review EVIDENCE=/absolute/path/A2-o53ou7qh.zip at AVR root. Accept scoped historical-build and watermark gaps, review license/secret publication gate. Conditional on GREEN exact stage, commit/push all three, verify clean HEAD=origin/main/fsck and upload three full Git snapshots. Web verifies and prepares STF-01-A formal registry/grammar/golden vectors; Codex only authorized disposable candidate; Web review/coordinated overlays; developer acceptance/publication. No upload or DB/legacy execution in A2-B.
