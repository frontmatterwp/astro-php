<?php
namespace AstroPHP\Internal\Generated;
final class C177 {
public static function f177($l0, $l1, $l2) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__astroPHP_G0 - 96) & 0xFFFFFFFF;
$__astroPHP_G0 = $l3;
$t0 = $l1 + 206; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l4 = ord($__astroPHP_M[$t0]);
$t1 = $l1 + 207; if ($t1 < 0 || $t1 + 1 > $__astroPHP_N) __oob($t1);
$l5 = ord($__astroPHP_M[$t1]);
do {
do {
do {
do {
do {
do {
do {
$t2 = $l1 + 296; if ($t2 < 0 || $t2 + 1 > $__astroPHP_N) __oob($t2);
$t3 = ((ord($__astroPHP_M[$t2])) !== 88);
if ($t3) { break 1; }
$t4 = $l1 + 553; if ($t4 < 0 || $t4 + 1 > $__astroPHP_N) __oob($t4);
$t5 = (ord($__astroPHP_M[$t4])) & 2;
if ($t5) { break 2; }
$t6 = C209::f209($l1);
$t7 = $t6;
if ($t7) { break 2; }
} while (false);
$l6 = 1;
do {
do {
do {
$t8 = $l1 + 296; if ($t8 < 0 || $t8 + 1 > $__astroPHP_N) __oob($t8);
$l7 = ord($__astroPHP_M[$t8]);
$t9 = ($l7 + 4294967189) & 0xFFFFFFFF;
if ($t9 === 0) { break 2; } elseif ($t9 === 1) { break 3; } elseif ($t9 === 2) { break 3; } elseif ($t9 === 3) { break 2; } else { break 1; }
} while (false);
$l6 = 1;
$t10 = ($l7 !== 39);
if ($t10) { break 2; }
} while (false);
$t11 = C205::f205($l1);
$l6 = $t11 & 255;
} while (false);
$l7 = 0;
$l8 = 255;
do {
do {
do {
$t12 = $l6;
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 3; } elseif ($t12 === 2) { break 2; } else { break 1; }
} while (false);
C586::f586(($l3 + 76) & 0xFFFFFFFF, $l1);
C587::f587(($l3 + 48) & 0xFFFFFFFF, $l1, ($l3 + 76) & 0xFFFFFFFF, 1);
$t13 = $l3 + 52; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l7 = unpack('V', $__astroPHP_M, $t13)[1];
$l8 = 11;
break 2;
} while (false);
C588::f588(($l3 + 56) & 0xFFFFFFFF, $l1, $l2);
$t14 = $l3 + 60; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$l7 = unpack('V', $__astroPHP_M, $t14)[1];
$t15 = $l3 + 56; if ($t15 < 0 || $t15 + 1 > $__astroPHP_N) __oob($t15);
$l8 = ord($__astroPHP_M[$t15]);
} while (false);
$l6 = $l7;
do {
$l7 = $l8;
$t16 = (($l7 & 255) === 255);
if ($t16) { break 1; }
$t17 = (($l7 & 255) !== 11);
if ($t17) { break 6; }
$t18 = (($l5 & 1) === 0);
if ($t18) { break 6; }
$t19 = $l6 + 34; $t20 = 1; if ($t19 < 0 || $t19 + 1 > $__astroPHP_N) __oob($t19);
$__astroPHP_M[$t19] = chr($t20 & 255);
$l1 = $l6;
$l6 = 11;
break 7;
} while (false);
C589::f589(($l3 + 40) & 0xFFFFFFFF, $l1, $l2);
do {
$t21 = $l3 + 40; if ($t21 < 0 || $t21 + 1 > $__astroPHP_N) __oob($t21);
$l6 = ord($__astroPHP_M[$t21]);
$t22 = ($l6 === 255);
if ($t22) { break 1; }
$t23 = $l3 + 44; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$l1 = unpack('V', $__astroPHP_M, $t23)[1];
$t24 = ($l6 !== 11);
if ($t24) { break 5; }
$t25 = (($l5 & 1) === 0);
if ($t25) { break 5; }
$t26 = $l1 + 34; $t27 = 1; if ($t26 < 0 || $t26 + 1 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255);
$l1 = $l1;
$l6 = 11;
break 7;
} while (false);
$t28 = $l1 + 288; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l6 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = $l1 + 296; if ($t29 < 0 || $t29 + 1 > $__astroPHP_N) __oob($t29);
$l9 = ord($__astroPHP_M[$t29]);
C560::f560(($l3 + 32) & 0xFFFFFFFF, $l1, 1);
$t30 = $l3 + 36; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l10 = unpack('V', $__astroPHP_M, $t30)[1];
$t31 = $l3 + 32; if ($t31 < 0 || $t31 + 1 > $__astroPHP_N) __oob($t31);
$l8 = ord($__astroPHP_M[$t31]);
$l7 = 0;
do {
$t32 = ($l9 !== 110);
if ($t32) { break 1; }
$t33 = $l3 + 80; $t34 = $l6; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$__astroPHP_M[$t33] = chr($t34 & 255); $__astroPHP_M[$t33 + 1] = chr(($t34 >> 8) & 255); $__astroPHP_M[$t33 + 2] = chr(($t34 >> 16) & 255); $__astroPHP_M[$t33 + 3] = chr(($t34 >> 24) & 255);
$t35 = $l1 + 548; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = $l3 + 84; $t37 = unpack('V', $__astroPHP_M, $t35)[1]; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$__astroPHP_M[$t36] = chr($t37 & 255); $__astroPHP_M[$t36 + 1] = chr(($t37 >> 8) & 255); $__astroPHP_M[$t36 + 2] = chr(($t37 >> 16) & 255); $__astroPHP_M[$t36 + 3] = chr(($t37 >> 24) & 255);
$l7 = 1;
} while (false);
$t38 = $l3 + 76; $t39 = $l7; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$__astroPHP_M[$t38] = chr($t39 & 255); $__astroPHP_M[$t38 + 1] = chr(($t39 >> 8) & 255); $__astroPHP_M[$t38 + 2] = chr(($t39 >> 16) & 255); $__astroPHP_M[$t38 + 3] = chr(($t39 >> 24) & 255);
do {
do {
do {
do {
$t40 = $l1 + 296; if ($t40 < 0 || $t40 + 1 > $__astroPHP_N) __oob($t40);
$l7 = ord($__astroPHP_M[$t40]);
$t41 = ($l7 !== 148);
if ($t41) { break 1; }
$t42 = (($l8 & 255) === 7);
if ($t42) { break 2; }
} while (false);
do {
$t43 = ($l7 + 4294967202) & 0xFFFFFFFF;
if ($t43 === 0) { break 1; } elseif ($t43 === 1) { break 1; } elseif ($t43 === 2) { break 4; } elseif ($t43 === 3) { break 4; } elseif ($t43 === 4) { break 1; } elseif ($t43 === 5) { break 4; } elseif ($t43 === 6) { break 4; } elseif ($t43 === 7) { break 4; } elseif ($t43 === 8) { break 4; } elseif ($t43 === 9) { break 1; } elseif ($t43 === 10) { break 4; } elseif ($t43 === 11) { break 4; } elseif ($t43 === 12) { break 4; } elseif ($t43 === 13) { break 4; } elseif ($t43 === 14) { break 4; } elseif ($t43 === 15) { break 4; } elseif ($t43 === 16) { break 4; } elseif ($t43 === 17) { break 4; } elseif ($t43 === 18) { break 4; } elseif ($t43 === 19) { break 4; } elseif ($t43 === 20) { break 1; } elseif ($t43 === 21) { break 4; } elseif ($t43 === 22) { break 4; } elseif ($t43 === 23) { break 4; } elseif ($t43 === 24) { break 1; } elseif ($t43 === 25) { break 4; } elseif ($t43 === 26) { break 4; } elseif ($t43 === 27) { break 1; } elseif ($t43 === 28) { break 1; } elseif ($t43 === 29) { break 4; } elseif ($t43 === 30) { break 4; } elseif ($t43 === 31) { break 1; } elseif ($t43 === 32) { break 4; } elseif ($t43 === 33) { break 4; } elseif ($t43 === 34) { break 1; } elseif ($t43 === 35) { break 4; } elseif ($t43 === 36) { break 4; } elseif ($t43 === 37) { break 4; } elseif ($t43 === 38) { break 4; } elseif ($t43 === 39) { break 4; } elseif ($t43 === 40) { break 4; } elseif ($t43 === 41) { break 4; } elseif ($t43 === 42) { break 1; } elseif ($t43 === 43) { break 4; } elseif ($t43 === 44) { break 4; } elseif ($t43 === 45) { break 1; } elseif ($t43 === 46) { break 1; } elseif ($t43 === 47) { break 4; } elseif ($t43 === 48) { break 1; } elseif ($t43 === 49) { break 4; } elseif ($t43 === 50) { break 4; } elseif ($t43 === 51) { break 1; } elseif ($t43 === 52) { break 1; } else { break 4; }
} while (false);
C582::f582(($l3 + 24) & 0xFFFFFFFF, $l1, $l6, $l8, $l10, ($l3 + 76) & 0xFFFFFFFF, $l2);
$t44 = $l3 + 28; if ($t44 < 0 || $t44 + 4 > $__astroPHP_N) __oob($t44);
$l1 = unpack('V', $__astroPHP_M, $t44)[1];
$l6 = 12;
break 2;
} while (false);
C590::f590(($l3 + 8) & 0xFFFFFFFF, $l1, $l6, $l10, 0, $l2);
$t45 = $l3 + 12; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l1 = unpack('V', $__astroPHP_M, $t45)[1];
do {
$t46 = (($l5 & 1) === 0);
if ($t46) { break 1; }
$t47 = $l1 + 34; $t48 = 1; if ($t47 < 0 || $t47 + 1 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255);
} while (false);
$l1 = $l1;
$l6 = 11;
} while (false);
$l1 = $l1;
$l6 = $l6;
break 7;
} while (false);
C580::f580(($l3 + 16) & 0xFFFFFFFF, $l1, $l6, $l8, $l10, $l2);
$t49 = $l3 + 20; if ($t49 < 0 || $t49 + 4 > $__astroPHP_N) __oob($t49);
$t50 = $l3 + 72; $t51 = unpack('V', $__astroPHP_M, $t49)[1]; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$__astroPHP_M[$t50] = chr($t51 & 255); $__astroPHP_M[$t50 + 1] = chr(($t51 >> 8) & 255); $__astroPHP_M[$t50 + 2] = chr(($t51 >> 16) & 255); $__astroPHP_M[$t50 + 3] = chr(($t51 >> 24) & 255);
$t52 = $l3 + 16; if ($t52 < 0 || $t52 + 1 > $__astroPHP_N) __oob($t52);
$t53 = $l3 + 68; $t54 = ord($__astroPHP_M[$t52]); if ($t53 < 0 || $t53 + 1 > $__astroPHP_N) __oob($t53);
$__astroPHP_M[$t53] = chr($t54 & 255);
$t55 = $l4 & 1;
if ($t55) { break 2; }
break 3;
} while (false);
C591::f591($l3, $l1);
$t56 = $l3 + 4; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l1 = unpack('V', $__astroPHP_M, $t56)[1];
$l6 = 30;
break 5;
} while (false);
C533::f533(($l3 + 68) & 0xFFFFFFFF);
} while (false);
do {
$t57 = (($l5 & 1) === 0);
if ($t57) { break 1; }
C553::f553(($l3 + 68) & 0xFFFFFFFF);
} while (false);
$t58 = $l3 + 72; if ($t58 < 0 || $t58 + 4 > $__astroPHP_N) __oob($t58);
$l1 = unpack('V', $__astroPHP_M, $t58)[1];
$t59 = $l3 + 68; if ($t59 < 0 || $t59 + 1 > $__astroPHP_N) __oob($t59);
$l6 = ord($__astroPHP_M[$t59]);
break 3;
} while (false);
$l1 = $l1;
$l6 = $l6;
break 2;
} while (false);
$l1 = $l6;
$l6 = $l7;
} while (false);
$t60 = $l0 + 4; $t61 = $l1; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l0; $t63 = $l6; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
$__astroPHP_G0 = ($l3 + 96) & 0xFFFFFFFF;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
