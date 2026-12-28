<?php
namespace AstroPHP\Internal\CompilerGenerated;
final class C4562 {
public static function f4562($l0, $l1, $l2) {
\AstroPHP\Internal\CompilerBudget::enter();
try {
global $__astroCompiler_M, $__astroCompiler_N;
$l3 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l2 + 8; if ($t0 < 0 || $t0 + 1 > $__astroCompiler_N) __oob($t0);
$l3 = ord($__astroCompiler_M[$t0]);
$t1 = $l3;
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 6; } elseif ($t1 === 2) { break 6; } elseif ($t1 === 3) { break 6; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 6; } elseif ($t1 === 6) { break 2; } elseif ($t1 === 7) { break 2; } elseif ($t1 === 8) { break 2; } elseif ($t1 === 9) { break 6; } elseif ($t1 === 10) { break 3; } elseif ($t1 === 11) { break 6; } elseif ($t1 === 12) { break 4; } elseif ($t1 === 13) { break 6; } elseif ($t1 === 14) { break 5; } else { break 6; }
} while (false);
$t2 = $l1 & 64;
if ($t2) { break 6; }
do {
$t3 = (($l1 & 128) === 0);
if ($t3) { break 1; }
$t4 = C4563::f4563($l2, 12);
$l1 = $t4;
break 8;
} while (false);
$t5 = (($l1 & 16384) === 0);
if ($t5) { break 8; }
$t6 = C4563::f4563($l2, 1);
$l1 = $t6;
break 7;
} while (false);
do {
$t7 = (($l1 & 14) === 0);
if ($t7) { break 1; }
$t8 = C4564::f4564($l2);
$l1 = $t8;
break 7;
} while (false);
do {
$t9 = (($l1 & 128) === 0);
if ($t9) { break 1; }
$t10 = C4563::f4563($l2, 12);
$l1 = $t10;
break 7;
} while (false);
do {
$t11 = (($l1 & 16) === 0);
if ($t11) { break 1; }
$t12 = C4563::f4563($l2, 10);
$l1 = $t12;
break 7;
} while (false);
do {
$t13 = (($l1 & 16384) === 0);
if ($t13) { break 1; }
$t14 = C4563::f4563($l2, 1);
$l1 = $t14;
break 7;
} while (false);
do {
$t15 = (($l1 & 32) === 0);
if ($t15) { break 1; }
$t16 = C4563::f4563($l2, 9);
$l1 = $t16;
break 7;
} while (false);
do {
$t17 = (($l1 & 256) === 0);
if ($t17) { break 1; }
$t18 = C4563::f4563($l2, 2);
$l1 = $t18;
break 7;
} while (false);
$t19 = (($l1 & 64) === 0);
if ($t19) { break 7; }
$t20 = C4563::f4563($l2, 0);
$l1 = $t20;
break 6;
} while (false);
$t21 = $l1 & 16;
if ($t21) { break 4; }
do {
$t22 = (($l1 & 32) === 0);
if ($t22) { break 1; }
$t23 = C4563::f4563($l2, 9);
$l1 = $t23;
break 6;
} while (false);
do {
$t24 = (($l1 & 256) === 0);
if ($t24) { break 1; }
$t25 = C4563::f4563($l2, 2);
$l1 = $t25;
break 6;
} while (false);
do {
$t26 = (($l1 & 16384) === 0);
if ($t26) { break 1; }
$t27 = C4563::f4563($l2, 1);
$l1 = $t27;
break 6;
} while (false);
$t28 = (($l1 & 128) === 0);
if ($t28) { break 6; }
$t29 = C4563::f4563($l2, 12);
$l1 = $t29;
break 5;
} while (false);
$t30 = $l1 & 128;
if ($t30) { break 3; }
do {
$t31 = (($l1 & 32) === 0);
if ($t31) { break 1; }
$t32 = C4563::f4563($l2, 9);
$l1 = $t32;
break 5;
} while (false);
do {
$t33 = (($l1 & 16384) === 0);
if ($t33) { break 1; }
$t34 = C4563::f4563($l2, 1);
$l1 = $t34;
break 5;
} while (false);
$t35 = (($l1 & 256) === 0);
if ($t35) { break 5; }
$t36 = C4563::f4563($l2, 2);
$l1 = $t36;
break 4;
} while (false);
$t37 = (__s32((__s16_32($l1 & 65535))) <= __s32(4294967295));
if ($t37) { break 2; }
do {
$t38 = (($l1 & 1) === 0);
if ($t38) { break 1; }
$t39 = C4563::f4563($l2, 4);
$l1 = $t39;
break 4;
} while (false);
do {
$t40 = (($l1 & 64) === 0);
if ($t40) { break 1; }
$t41 = C4563::f4563($l2, 0);
$l1 = $t41;
break 4;
} while (false);
$t42 = (($l1 & 256) === 0);
if ($t42) { break 4; }
$t43 = C4563::f4563($l2, 2);
$l1 = $t43;
break 3;
} while (false);
$t44 = C3887::f3887($l3);
$l3 = $t44 & 65535;
$t45 = (($l3 & $l1) !== $l3);
if ($t45) { break 3; }
} while (false);
$t46 = C4290::f4290($l2);
$l1 = $t46;
} while (false);
C3573::f3573(($l0 + 320) & 0xFFFFFFFF, $l1);
} while (false);
} finally { \AstroPHP\Internal\CompilerBudget::leave(); }
}


}
