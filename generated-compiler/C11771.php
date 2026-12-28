<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C11771 {
public static function f11771($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
do {
$t0 = ($l2 === 0);
if ($t0) { break 1; }
$l3 = ($l2 + 4294967289) & 0xFFFFFFFF;
$l4 = (($l3 > $l2)) ? 0 : $l3;
$l5 = (((($l1 + 3) & 0xFFFFFFFF) & 4294967292) - $l1) & 0xFFFFFFFF;
$l3 = 0;
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
do {
do {
do {
do {
$t1 = (($l1 + $l3) & 0xFFFFFFFF); if ($t1 < 0 || $t1 + 1 > $__astroCompiler_N) __oob($t1);
$l6 = ord($__astroCompiler_M[$t1]);
$l7 = __s8_32($l6 & 255);
$t2 = (__s32($l7) < __s32(0));
if ($t2) { break 1; }
$t3 = (($l5 - $l3) & 0xFFFFFFFF) & 3;
if ($t3) { break 2; }
$t4 = ($l3 >= $l4);
if ($t4) { break 3; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$l6 = ($l1 + $l3) & 0xFFFFFFFF;
$t5 = (($l6 + 4) & 0xFFFFFFFF); if ($t5 < 0 || $t5 + 4 > $__astroCompiler_N) __oob($t5);
$t6 = $l6; if ($t6 < 0 || $t6 + 4 > $__astroCompiler_N) __oob($t6);
$t7 = ((unpack('V', $__astroCompiler_M, $t5)[1]) | (unpack('V', $__astroCompiler_M, $t6)[1])) & 2155905152;
if ($t7) { break 4; }
$l3 = ($l3 + 8) & 0xFFFFFFFF;
$t8 = ($l3 < $l4);
if ($t8) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l9 = 1103806595072;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t9 = $l6 + 1259299; if ($t9 < 0 || $t9 + 1 > $__astroCompiler_N) __oob($t9);
$t10 = ((ord($__astroCompiler_M[$t9])) + 4294967294) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 3; } else { break 8; }
} while (false);
$l6 = ($l3 + 1) & 0xFFFFFFFF;
$t11 = ($l6 < $l2);
if ($t11) { break 3; }
$l9 = 0;
break 7;
} while (false);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$t12 = ($l8 < $l2);
if ($t12) { break 3; }
$l9 = 0;
break 6;
} while (false);
$l8 = ($l3 + 1) & 0xFFFFFFFF;
$t13 = ($l8 < $l2);
if ($t13) { break 3; }
$l9 = 0;
break 5;
} while (false);
$t14 = (($l1 + $l6) & 0xFFFFFFFF); if ($t14 < 0 || $t14 + 1 > $__astroCompiler_N) __oob($t14);
$t15 = (__s32((__s8_32(ord($__astroCompiler_M[$t14])))) > __s32(4294967231));
if ($t15) { break 4; }
break 5;
} while (false);
$t16 = (($l1 + $l8) & 0xFFFFFFFF); if ($t16 < 0 || $t16 + 1 > $__astroCompiler_N) __oob($t16);
$l8 = __s8_32(ord($__astroCompiler_M[$t16]));
do {
do {
do {
$t17 = ($l6 + 4294967072) & 0xFFFFFFFF;
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { break 3; } elseif ($t17 === 2) { break 3; } elseif ($t17 === 3) { break 3; } elseif ($t17 === 4) { break 3; } elseif ($t17 === 5) { break 3; } elseif ($t17 === 6) { break 3; } elseif ($t17 === 7) { break 3; } elseif ($t17 === 8) { break 3; } elseif ($t17 === 9) { break 3; } elseif ($t17 === 10) { break 3; } elseif ($t17 === 11) { break 3; } elseif ($t17 === 12) { break 3; } elseif ($t17 === 13) { break 2; } else { break 3; }
} while (false);
$t18 = (($l8 & 4294967264) === 4294967200);
if ($t18) { break 4; }
break 5;
} while (false);
$t19 = (__s32($l8) > __s32(4294967199));
if ($t19) { break 4; }
break 3;
} while (false);
do {
$t20 = (((($l7 + 31) & 0xFFFFFFFF) & 255) < 12);
if ($t20) { break 1; }
$t21 = (($l7 & 4294967294) !== 4294967278);
if ($t21) { break 4; }
$t22 = (__s32($l8) < __s32(4294967232));
if ($t22) { break 3; }
break 4;
} while (false);
$t23 = (__s32($l8) < __s32(4294967232));
if ($t23) { break 2; }
break 3;
} while (false);
$t24 = (($l1 + $l8) & 0xFFFFFFFF); if ($t24 < 0 || $t24 + 1 > $__astroCompiler_N) __oob($t24);
$l8 = __s8_32(ord($__astroCompiler_M[$t24]));
do {
do {
do {
do {
$t25 = ($l6 + 4294967056) & 0xFFFFFFFF;
if ($t25 === 0) { break 2; } elseif ($t25 === 1) { break 1; } elseif ($t25 === 2) { break 1; } elseif ($t25 === 3) { break 1; } elseif ($t25 === 4) { break 3; } else { break 1; }
} while (false);
$t26 = (((($l7 + 15) & 0xFFFFFFFF) & 255) > 2);
if ($t26) { break 5; }
$t27 = (__s32($l8) < __s32(4294967232));
if ($t27) { break 3; }
break 5;
} while (false);
$t28 = (((($l8 + 112) & 0xFFFFFFFF) & 255) < 48);
if ($t28) { break 2; }
break 4;
} while (false);
$t29 = (__s32($l8) > __s32(4294967183));
if ($t29) { break 3; }
} while (false);
do {
$l6 = ($l3 + 2) & 0xFFFFFFFF;
$t30 = ($l6 < $l2);
if ($t30) { break 1; }
$l9 = 0;
break 3;
} while (false);
do {
$t31 = (($l1 + $l6) & 0xFFFFFFFF); if ($t31 < 0 || $t31 + 1 > $__astroCompiler_N) __oob($t31);
$t32 = (__s32((__s8_32(ord($__astroCompiler_M[$t31])))) <= __s32(4294967231));
if ($t32) { break 1; }
$l9 = 2203318222848;
break 3;
} while (false);
$l9 = 0;
$l6 = ($l3 + 3) & 0xFFFFFFFF;
$t33 = ($l6 >= $l2);
if ($t33) { break 2; }
$t34 = (($l1 + $l6) & 0xFFFFFFFF); if ($t34 < 0 || $t34 + 1 > $__astroCompiler_N) __oob($t34);
$t35 = (__s32((__s8_32(ord($__astroCompiler_M[$t34])))) < __s32(4294967232));
if ($t35) { break 3; }
$l9 = 3302829850624;
break 2;
} while (false);
$l9 = 0;
$l6 = ($l3 + 2) & 0xFFFFFFFF;
$t36 = ($l6 >= $l2);
if ($t36) { break 1; }
$t37 = (($l1 + $l6) & 0xFFFFFFFF); if ($t37 < 0 || $t37 + 1 > $__astroCompiler_N) __oob($t37);
$t38 = (__s32((__s8_32(ord($__astroCompiler_M[$t37])))) <= __s32(4294967231));
if ($t38) { break 2; }
$l9 = 2203318222848;
} while (false);
$t39 = $l0 + 4; $t40 = $l9 | $l3; if ($t39 < 0 || $t39 + 8 > $__astroCompiler_N) __oob($t39);
__st64($__astroCompiler_M, $t39, $t40);
$t41 = $l0; $t42 = 1; if ($t41 < 0 || $t41 + 4 > $__astroCompiler_N) __oob($t41);
$__astroCompiler_M[$t41] = chr($t42 & 255); $__astroCompiler_M[$t41 + 1] = chr(($t42 >> 8) & 255); $__astroCompiler_M[$t41 + 2] = chr(($t42 >> 16) & 255); $__astroCompiler_M[$t41 + 3] = chr(($t42 >> 24) & 255);
return;
} while (false);
$l3 = ($l6 + 1) & 0xFFFFFFFF;
break 3;
} while (false);
$l3 = ($l3 + 1) & 0xFFFFFFFF;
break 2;
} while (false);
$t43 = ($l3 >= $l2);
if ($t43) { break 1; }
while (true) {
\AstroPHP\Internal\CompilerBudget::tick();
$t44 = (($l1 + $l3) & 0xFFFFFFFF); if ($t44 < 0 || $t44 + 1 > $__astroCompiler_N) __oob($t44);
$t45 = (__s32((__s8_32(ord($__astroCompiler_M[$t44])))) < __s32(0));
if ($t45) { break 2; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t46 = ($l2 !== $l3);
if ($t46) { continue 1; }
break 4;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t47 = ($l3 < $l2);
if ($t47) { continue 1; }
break;
}
} while (false);
$t48 = $l0 + 8; $t49 = $l2; if ($t48 < 0 || $t48 + 4 > $__astroCompiler_N) __oob($t48);
$__astroCompiler_M[$t48] = chr($t49 & 255); $__astroCompiler_M[$t48 + 1] = chr(($t49 >> 8) & 255); $__astroCompiler_M[$t48 + 2] = chr(($t49 >> 16) & 255); $__astroCompiler_M[$t48 + 3] = chr(($t49 >> 24) & 255);
$t50 = $l0 + 4; $t51 = $l1; if ($t50 < 0 || $t50 + 4 > $__astroCompiler_N) __oob($t50);
$__astroCompiler_M[$t50] = chr($t51 & 255); $__astroCompiler_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroCompiler_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroCompiler_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l0; $t53 = 0; if ($t52 < 0 || $t52 + 4 > $__astroCompiler_N) __oob($t52);
$__astroCompiler_M[$t52] = chr($t53 & 255); $__astroCompiler_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroCompiler_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroCompiler_M[$t52 + 3] = chr(($t53 >> 24) & 255);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
