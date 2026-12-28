<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11701 {
public static function f11701($l0) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
global $__astroCompiler_G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0.0;
$l1 = ($__astroCompiler_G0 - 16) & 0xFFFFFFFF;
$__astroCompiler_G0 = $l1;
do {
do {
$l2 = unpack('V', pack('g', $l0))[1];
$l3 = $l2 & 2147483647;
$t0 = ($l3 > 1061752794);
if ($t0) { break 1; }
$t1 = ($l3 < 964689920);
if ($t1) { break 2; }
$t2 = C11700::f11700($l0, 0);
$l0 = $t2;
break 2;
} while (false);
do {
$t3 = ($l3 > 1081824209);
if ($t3) { break 1; }
$l4 = $l0;
do {
$t4 = ($l3 > 1075235811);
if ($t4) { break 1; }
$t5 = C11700::f11700((((__s32($l2) < __s32(0))) ? (1.5707963267948966) : (-1.5707963267948966)) + $l4, 1);
$l0 = $t5;
break 3;
} while (false);
$t6 = C11700::f11700((((__s32($l2) < __s32(0))) ? (3.141592653589793) : (-3.141592653589793)) + $l4, 0);
$l0 = $t6;
break 2;
} while (false);
do {
$t7 = ($l3 > 1088565717);
if ($t7) { break 1; }
$l4 = $l0;
do {
$t8 = ($l3 > 1085271519);
if ($t8) { break 1; }
$t9 = C11700::f11700((((__s32($l2) < __s32(0))) ? (4.71238898038469) : (-4.71238898038469)) + $l4, 1);
$l0 = $t9;
break 3;
} while (false);
$t10 = C11700::f11700((((__s32($l2) < __s32(0))) ? (6.283185307179586) : (-6.283185307179586)) + $l4, 0);
$l0 = $t10;
break 2;
} while (false);
do {
$t11 = ($l3 < 2139095040);
if ($t11) { break 1; }
$l0 = __f32($l0 - $l0);
break 2;
} while (false);
$t12 = C11674::f11674($l0, ($l1 + 8) & 0xFFFFFFFF);
$l3 = $t12;
$t13 = $l1 + 8; if ($t13 < 0 || $t13 + 8 > $__astroCompiler_N) __oob($t13);
$t14 = C11700::f11700(unpack('e', $__astroCompiler_M, $t13)[1], $l3 & 1);
$l0 = $t14;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
