<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11133 {
public static function f11133($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l2 = 0;
do {
$t0 = $l0; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l3 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = $l3; if ($t1 < 0 || $t1 + 4 > $__astroCompiler_N) __oob($t1);
$l0 = unpack('V', $__astroCompiler_M, $t1)[1];
$l4 = ((__s32($l0) > __s32(2))) ? (($l0 + 4294967293) & 0xFFFFFFFF) : 1;
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l0 = unpack('V', $__astroCompiler_M, $t2)[1];
$t3 = $l0; if ($t3 < 0 || $t3 + 4 > $__astroCompiler_N) __oob($t3);
$l1 = unpack('V', $__astroCompiler_M, $t3)[1];
$t4 = ($l4 !== (((__s32($l1) > __s32(2))) ? (($l1 + 4294967293) & 0xFFFFFFFF) : 1));
if ($t4) { break 1; }
do {
do {
do {
do {
$t5 = $l4;
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 3; } elseif ($t5 === 2) { break 2; } else { break 1; }
} while (false);
$t6 = $l3 + 4; if ($t6 < 0 || $t6 + 1 > $__astroCompiler_N) __oob($t6);
$t7 = $l0 + 4; if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = ((ord($__astroCompiler_M[$t6])) === (ord($__astroCompiler_M[$t7])));
if ($t8) { break 3; }
break 4;
} while (false);
$t9 = C7497::f7497(($l3 + 4) & 0xFFFFFFFF, ($l0 + 4) & 0xFFFFFFFF);
$t10 = $t9;
if ($t10) { break 2; }
break 3;
} while (false);
$t11 = C11131::f11131($l3, $l0);
$t12 = ($t11 === 0);
if ($t12) { break 2; }
} while (false);
$t13 = $l3 + 28; if ($t13 < 0 || $t13 + 4 > $__astroCompiler_N) __oob($t13);
$l1 = unpack('V', $__astroCompiler_M, $t13)[1];
$t14 = $l0 + 28; if ($t14 < 0 || $t14 + 4 > $__astroCompiler_N) __oob($t14);
$t15 = ($l1 !== (unpack('V', $__astroCompiler_M, $t14)[1]));
if ($t15) { break 1; }
$t16 = $l3 + 24; if ($t16 < 0 || $t16 + 4 > $__astroCompiler_N) __oob($t16);
$t17 = $l0 + 24; if ($t17 < 0 || $t17 + 4 > $__astroCompiler_N) __oob($t17);
$t18 = C11702::f11702(unpack('V', $__astroCompiler_M, $t16)[1], unpack('V', $__astroCompiler_M, $t17)[1], ($l1 << (2 & 31)) & 0xFFFFFFFF);
$t19 = $t18;
if ($t19) { break 1; }
$t20 = C11132::f11132(($l3 + 32) & 0xFFFFFFFF, ($l0 + 32) & 0xFFFFFFFF);
$l2 = $t20;
} while (false);
return $l2;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
