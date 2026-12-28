<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C7311 {
public static function f7311($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = ($__astroCompiler_G0 - 48) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l2;
$t0 = $l0 + 976; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
C7317::f7317(($l2 + 8) & 0xFFFFFFFF, ($l0 + 112) & 0xFFFFFFFF, ord($__astroCompiler_M[$t0]), 1197748);
$t1 = $l2 + 12; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l3 = unpack('V', $__astroCompiler_M, $t1)[1];
$t2 = $l2 + 8; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l4 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0 + 976; if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
C7317::f7317($l2, $l0, ord($__astroCompiler_M[$t3]), 1197764);
do {
do {
$t4 = $l2 + 4; if ($t4 < 0 || $t4 + 4 > $__astroCompiler_N) __oob($t4);
$l0 = unpack('V', $__astroCompiler_M, $t4)[1];
$t5 = ($l1 >= $l0);
if ($t5) { break 1; }
$t6 = $l2; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = (((unpack('V', $__astroCompiler_M, $t6)[1]) + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF); if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
C7286::f7286(($l2 + 16) & 0xFFFFFFFF, ((unpack('V', $__astroCompiler_M, $t7)[1]) + 8) & 0xFFFFFFFF);
$t8 = ($l1 < $l3);
if ($t8) { break 2; }
C11779::f11779($l1, $l3, 1197032);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
C11779::f11779($l1, $l0, 1197016);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = ($l4 + (($l1 << (5 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$t9 = $l2 + 40; if ($t9 < 0 || $t9 + 8 > $__astroCompiler_N) __oob($t9);
$t10 = $l0 + 24; $t11 = unpack('P', $__astroCompiler_M, $t9)[1]; if ($t10 < 0 || $t10 + 8 > $__astroCompiler_N) __oob($t10);
__st64($__astroCompiler_M, $t10, $t11);
$t12 = $l2 + 32; if ($t12 < 0 || $t12 + 8 > $__astroCompiler_N) __oob($t12);
$t13 = $l0 + 16; $t14 = unpack('P', $__astroCompiler_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
__st64($__astroCompiler_M, $t13, $t14);
$t15 = $l2 + 24; if ($t15 < 0 || $t15 + 8 > $__astroCompiler_N) __oob($t15);
$t16 = $l0 + 8; $t17 = unpack('P', $__astroCompiler_M, $t15)[1]; if ($t16 < 0 || $t16 + 8 > $__astroCompiler_N) __oob($t16);
__st64($__astroCompiler_M, $t16, $t17);
$t18 = $l2 + 16; if ($t18 < 0 || $t18 + 8 > $__astroCompiler_N) __oob($t18);
$t19 = $l0; $t20 = unpack('P', $__astroCompiler_M, $t18)[1]; if ($t19 < 0 || $t19 + 8 > $__astroCompiler_N) __oob($t19);
__st64($__astroCompiler_M, $t19, $t20);
$__astroCompiler_G0 = ($l2 + 48) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
