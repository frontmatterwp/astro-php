<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11840 {
public static function f11840($l0, $l1) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
do {
$t0 = $l1 + 4; if ($t0 < 0 || $t0 + 4 > $__astroCompiler_N) __oob($t0);
$l2 = unpack('V', $__astroCompiler_M, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
$t2 = $l1; if ($t2 < 0 || $t2 + 4 > $__astroCompiler_N) __oob($t2);
$l3 = unpack('V', $__astroCompiler_M, $t2)[1];
$l4 = 0;
do {
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l5 = ($l4 + 1) & 0xFFFFFFFF;
do {
do {
$t3 = (($l3 + $l4) & 0xFFFFFFFF); if ($t3 < 0 || $t3 + 1 > $__astroCompiler_N) __oob($t3);
$l6 = ord($__astroCompiler_M[$t3]);
$l7 = __s8_32($l6 & 255);
$t4 = (__s32($l7) <= __s32(4294967295));
if ($t4) { break 1; }
$l4 = $l5;
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t5 = $l6 + 1259299; if ($t5 < 0 || $t5 + 1 > $__astroCompiler_N) __oob($t5);
$t6 = ((ord($__astroCompiler_M[$t5])) + 4294967294) & 0xFFFFFFFF;
if ($t6 === 0) { break 1; } elseif ($t6 === 1) { break 2; } elseif ($t6 === 2) { break 3; } else { break 14; }
} while (false);
$t7 = ((($l5 < $l2)) ? (($l3 + $l5) & 0xFFFFFFFF) : 1078976); if ($t7 < 0 || $t7 + 1 > $__astroCompiler_N) __oob($t7);
$t8 = (__s32((__s8_32(ord($__astroCompiler_M[$t7])))) >= __s32(4294967232));
if ($t8) { break 13; }
$l4 = ($l4 + 2) & 0xFFFFFFFF;
break 11;
} while (false);
$t9 = ((($l5 < $l2)) ? (($l3 + $l5) & 0xFFFFFFFF) : 1078976); if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$l8 = __s8_32(ord($__astroCompiler_M[$t9]));
$t10 = ($l6 + 4294967072) & 0xFFFFFFFF;
if ($t10 === 0) { break 2; } elseif ($t10 === 1) { break 4; } elseif ($t10 === 2) { break 4; } elseif ($t10 === 3) { break 4; } elseif ($t10 === 4) { break 4; } elseif ($t10 === 5) { break 4; } elseif ($t10 === 6) { break 4; } elseif ($t10 === 7) { break 4; } elseif ($t10 === 8) { break 4; } elseif ($t10 === 9) { break 4; } elseif ($t10 === 10) { break 4; } elseif ($t10 === 11) { break 4; } elseif ($t10 === 12) { break 4; } elseif ($t10 === 13) { break 3; } else { break 4; }
} while (false);
$t11 = ((($l5 < $l2)) ? (($l3 + $l5) & 0xFFFFFFFF) : 1078976); if ($t11 < 0 || $t11 + 1 > $__astroCompiler_N) __oob($t11);
$l8 = __s8_32(ord($__astroCompiler_M[$t11]));
$t12 = ($l6 + 4294967056) & 0xFFFFFFFF;
if ($t12 === 0) { break 5; } elseif ($t12 === 1) { break 4; } elseif ($t12 === 2) { break 4; } elseif ($t12 === 3) { break 4; } elseif ($t12 === 4) { break 6; } else { break 4; }
} while (false);
$t13 = (($l8 & 4294967264) !== 4294967200);
if ($t13) { break 10; }
break 7;
} while (false);
$t14 = (__s32($l8) > __s32(4294967199));
if ($t14) { break 9; }
break 6;
} while (false);
do {
$t15 = (((($l7 + 31) & 0xFFFFFFFF) & 255) < 12);
if ($t15) { break 1; }
$t16 = (($l7 & 4294967294) !== 4294967278);
if ($t16) { break 9; }
$t17 = (__s32($l8) >= __s32(4294967232));
if ($t17) { break 9; }
break 6;
} while (false);
$t18 = (__s32($l8) >= __s32(4294967232));
if ($t18) { break 8; }
break 5;
} while (false);
$t19 = (((($l7 + 15) & 0xFFFFFFFF) & 255) > 2);
if ($t19) { break 7; }
$t20 = (__s32($l8) >= __s32(4294967232));
if ($t20) { break 7; }
break 3;
} while (false);
$t21 = (((($l8 + 112) & 0xFFFFFFFF) & 255) >= 48);
if ($t21) { break 6; }
break 2;
} while (false);
$t22 = (__s32($l8) > __s32(4294967183));
if ($t22) { break 5; }
} while (false);
$l5 = ($l4 + 2) & 0xFFFFFFFF;
$t23 = ((($l5 < $l2)) ? (($l3 + $l5) & 0xFFFFFFFF) : 1078976); if ($t23 < 0 || $t23 + 1 > $__astroCompiler_N) __oob($t23);
$t24 = (__s32((__s8_32(ord($__astroCompiler_M[$t23])))) > __s32(4294967231));
if ($t24) { break 4; }
$l5 = ($l4 + 3) & 0xFFFFFFFF;
$t25 = ((($l5 < $l2)) ? (($l3 + $l5) & 0xFFFFFFFF) : 1078976); if ($t25 < 0 || $t25 + 1 > $__astroCompiler_N) __oob($t25);
$t26 = (__s32((__s8_32(ord($__astroCompiler_M[$t25])))) > __s32(4294967231));
if ($t26) { break 4; }
$l4 = ($l4 + 4) & 0xFFFFFFFF;
break 2;
} while (false);
$l5 = ($l4 + 2) & 0xFFFFFFFF;
$t27 = ((($l5 < $l2)) ? (($l3 + $l5) & 0xFFFFFFFF) : 1078976); if ($t27 < 0 || $t27 + 1 > $__astroCompiler_N) __oob($t27);
$t28 = (__s32((__s8_32(ord($__astroCompiler_M[$t27])))) >= __s32(4294967232));
if ($t28) { break 3; }
$l4 = ($l4 + 3) & 0xFFFFFFFF;
} while (false);
$l5 = $l4;
$t29 = ($l4 < $l2);
if ($t29) { continue 1; }
break;
}
} while (false);
$t30 = $l0 + 4; $t31 = $l4; if ($t30 < 0 || $t30 + 4 > $__astroCompiler_N) __oob($t30);
$__astroCompiler_M[$t30] = chr($t31 & 255); $__astroCompiler_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroCompiler_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroCompiler_M[$t30 + 3] = chr(($t31 >> 24) & 255);
$t32 = $l0; $t33 = $l3; if ($t32 < 0 || $t32 + 4 > $__astroCompiler_N) __oob($t32);
$__astroCompiler_M[$t32] = chr($t33 & 255); $__astroCompiler_M[$t32 + 1] = chr(($t33 >> 8) & 255); $__astroCompiler_M[$t32 + 2] = chr(($t33 >> 16) & 255); $__astroCompiler_M[$t32 + 3] = chr(($t33 >> 24) & 255);
$t34 = $l1 + 4; $t35 = ($l2 - $l5) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroCompiler_N) __oob($t34);
$__astroCompiler_M[$t34] = chr($t35 & 255); $__astroCompiler_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroCompiler_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroCompiler_M[$t34 + 3] = chr(($t35 >> 24) & 255);
$t36 = $l1; $t37 = ($l3 + $l5) & 0xFFFFFFFF; if ($t36 < 0 || $t36 + 4 > $__astroCompiler_N) __oob($t36);
$__astroCompiler_M[$t36] = chr($t37 & 255); $__astroCompiler_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroCompiler_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroCompiler_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$t38 = $l0 + 12; $t39 = ($l5 - $l4) & 0xFFFFFFFF; if ($t38 < 0 || $t38 + 4 > $__astroCompiler_N) __oob($t38);
$__astroCompiler_M[$t38] = chr($t39 & 255); $__astroCompiler_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroCompiler_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroCompiler_M[$t38 + 3] = chr(($t39 >> 24) & 255);
$t40 = $l0 + 8; $t41 = ($l3 + $l4) & 0xFFFFFFFF; if ($t40 < 0 || $t40 + 4 > $__astroCompiler_N) __oob($t40);
$__astroCompiler_M[$t40] = chr($t41 & 255); $__astroCompiler_M[$t40 + 1] = chr(($t41 >> 8) & 255); $__astroCompiler_M[$t40 + 2] = chr(($t41 >> 16) & 255); $__astroCompiler_M[$t40 + 3] = chr(($t41 >> 24) & 255);
return;
} while (false);
$t42 = $l0; $t43 = 0; if ($t42 < 0 || $t42 + 4 > $__astroCompiler_N) __oob($t42);
$__astroCompiler_M[$t42] = chr($t43 & 255); $__astroCompiler_M[$t42 + 1] = chr(($t43 >> 8) & 255); $__astroCompiler_M[$t42 + 2] = chr(($t43 >> 16) & 255); $__astroCompiler_M[$t42 + 3] = chr(($t43 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
