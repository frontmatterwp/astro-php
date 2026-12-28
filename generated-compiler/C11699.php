<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11699 {
public static function f11699($l0) {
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
$t2 = C11672::f11672($l0);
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
do {
$t5 = (__s32($l2) > __s32(4294967295));
if ($t5) { break 1; }
$t6 = C11671::f11671($l4 + (1.5707963267948966));
$l0 = -$t6;
break 4;
} while (false);
$t7 = C11671::f11671($l4 + (-1.5707963267948966));
$l0 = $t7;
break 3;
} while (false);
$t8 = C11672::f11672(-((((__s32($l2) > __s32(4294967295))) ? (-3.141592653589793) : (3.141592653589793)) + $l4));
$l0 = $t8;
break 2;
} while (false);
do {
$t9 = ($l3 > 1088565717);
if ($t9) { break 1; }
do {
$t10 = ($l3 > 1085271519);
if ($t10) { break 1; }
$l4 = $l0;
do {
$t11 = (__s32($l2) > __s32(4294967295));
if ($t11) { break 1; }
$t12 = C11671::f11671($l4 + (4.71238898038469));
$l0 = $t12;
break 4;
} while (false);
$t13 = C11671::f11671($l4 + (-4.71238898038469));
$l0 = -$t13;
break 3;
} while (false);
$t14 = C11672::f11672((((__s32($l2) < __s32(0))) ? (6.283185307179586) : (-6.283185307179586)) + $l0);
$l0 = $t14;
break 2;
} while (false);
do {
$t15 = ($l3 < 2139095040);
if ($t15) { break 1; }
$l0 = __f32($l0 - $l0);
break 2;
} while (false);
$t16 = C11674::f11674($l0, ($l1 + 8) & 0xFFFFFFFF);
$l3 = $t16;
$t17 = $l1 + 8; if ($t17 < 0 || $t17 + 8 > $__astroCompiler_N) __oob($t17);
$l4 = unpack('e', $__astroCompiler_M, $t17)[1];
do {
do {
do {
do {
$t18 = $l3 & 3;
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 2; } elseif ($t18 === 2) { break 3; } elseif ($t18 === 3) { break 4; } else { break 1; }
} while (false);
$t19 = C11672::f11672($l4);
$l0 = $t19;
break 4;
} while (false);
$t20 = C11671::f11671($l4);
$l0 = $t20;
break 3;
} while (false);
$t21 = C11672::f11672(-$l4);
$l0 = $t21;
break 2;
} while (false);
$t22 = C11671::f11671($l4);
$l0 = -$t22;
} while (false);
$__astroCompiler_G0 = ($l1 + 16) & 0xFFFFFFFF;
return $l0;
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
