<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C6144 {
public static function f6144($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l1 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l0 + 4; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$t2 = ($l1 !== (unpack('V', $__astroCompiler_M, $t1)[1]));
if ($t2) { break 1; }
$s0 = 4294967295;
return $s0;
} while (false);
$t3 = $l0; $t4 = ($l1 + 1) & 0xFFFFFFFF; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$__astroCompiler_M[$t3] = chr($t4 & 255); $__astroCompiler_M[$t3 + 1] = chr(($t4 >> 8) & 255); $__astroCompiler_M[$t3 + 2] = chr(($t4 >> 16) & 255); $__astroCompiler_M[$t3 + 3] = chr(($t4 >> 24) & 255);
do {
$t5 = $l1; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$l2 = ord($__astroCompiler_M[$t5]);
$t6 = (__s32((__s8_32($l2 & 255))) > __s32(4294967295));
if ($t6) { break 1; }
$t7 = $l0; $t8 = ($l1 + 2) & 0xFFFFFFFF; if ($t7 < 0 || $t7 + 4 > $__astroCompiler_N) __oob($t7);
$__astroCompiler_M[$t7] = chr($t8 & 255); $__astroCompiler_M[$t7 + 1] = chr(($t8 >> 8) & 255); $__astroCompiler_M[$t7 + 2] = chr(($t8 >> 16) & 255); $__astroCompiler_M[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l1 + 1; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l3 = (ord($__astroCompiler_M[$t9])) & 63;
$l4 = $l2 & 31;
do {
$t10 = ($l2 > 223);
if ($t10) { break 1; }
$s0 = (($l4 << (6 & 31)) & 0xFFFFFFFF) | $l3;
return $s0;
} while (false);
$t11 = $l0; $t12 = ($l1 + 3) & 0xFFFFFFFF; if ($t11 < 0 || $t11 + 4 > $__astroCompiler_N) __oob($t11);
$__astroCompiler_M[$t11] = chr($t12 & 255); $__astroCompiler_M[$t11 + 1] = chr(($t12 >> 8) & 255); $__astroCompiler_M[$t11 + 2] = chr(($t12 >> 16) & 255); $__astroCompiler_M[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l1 + 2; if ($t13 < 0 || $t13 + 1 > $__astroCompiler_N) __oob($t13);
$l3 = (($l3 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t13])) & 63);
do {
$t14 = ($l2 >= 240);
if ($t14) { break 1; }
$s0 = $l3 | (($l4 << (12 & 31)) & 0xFFFFFFFF);
return $s0;
} while (false);
$t15 = $l0; $t16 = ($l1 + 4) & 0xFFFFFFFF; if ($t15 < 0 || $t15 + 4 > $__astroCompiler_N) __oob($t15);
$__astroCompiler_M[$t15] = chr($t16 & 255); $__astroCompiler_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroCompiler_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroCompiler_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = $l1 + 3; if ($t17 < 0 || $t17 + 1 > $__astroCompiler_N) __oob($t17);
$l2 = ((($l3 << (6 & 31)) & 0xFFFFFFFF) | ((ord($__astroCompiler_M[$t17])) & 63)) | ((($l4 << (18 & 31)) & 0xFFFFFFFF) & 1835008);
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
