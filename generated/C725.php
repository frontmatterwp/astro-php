<?php
namespace AstroPHP\Internal\Generated;
final class C725 {
public static function f725($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
global $__astroPHP_G0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l7 = ($__astroPHP_G0 - 64) & 0xFFFFFFFF;
$__astroPHP_G0 = $l7;
do {
do {
do {
do {
do {
$t0 = $l1 + 296; if ($t0 < 0 || $t0 + 8 > $__astroPHP_N) __oob($t0);
$l8 = ((unpack('P', $__astroPHP_M, $t0)[1]) & 0xFFFFFFFF);
$t1 = (($l8 & 255) + 4294967271) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 1; } elseif ($t1 === 3) { break 1; } elseif ($t1 === 4) { break 1; } elseif ($t1 === 5) { break 1; } elseif ($t1 === 6) { break 1; } elseif ($t1 === 7) { break 1; } elseif ($t1 === 8) { break 1; } elseif ($t1 === 9) { break 1; } elseif ($t1 === 10) { break 1; } elseif ($t1 === 11) { break 1; } elseif ($t1 === 12) { break 1; } elseif ($t1 === 13) { break 1; } elseif ($t1 === 14) { break 1; } elseif ($t1 === 15) { break 1; } elseif ($t1 === 16) { break 1; } elseif ($t1 === 17) { break 1; } elseif ($t1 === 18) { break 3; } else { break 1; }
} while (false);
C718::f718(($l7 + 8) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, 64, $l5, $l6);
$t2 = $l7 + 12; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$l6 = 9;
break 3;
} while (false);
C721::f721(($l7 + 16) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l6, 16, $l5);
$t3 = $l7 + 20; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l1 = unpack('V', $__astroPHP_M, $t3)[1];
$l6 = 7;
break 2;
} while (false);
do {
$t4 = (((($l8 + 4294967291) & 0xFFFFFFFF) & 255) > 86);
if ($t4) { break 1; }
$t5 = $l1 + 298; if ($t5 < 0 || $t5 + 1 > $__astroPHP_N) __oob($t5);
$t6 = (((ord($__astroPHP_M[$t5])) & 1) === 0);
if ($t6) { break 1; }
$t7 = $l1 + 288; if ($t7 < 0 || $t7 + 8 > $__astroPHP_N) __oob($t7);
$l14 = unpack('P', $__astroPHP_M, $t7)[1];
C150::f150($l1, ($l14 & 0xFFFFFFFF), ((__shru64($l14, 32)) & 0xFFFFFFFF));
} while (false);
$t8 = $l1 + 292; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1 + 548; $t10 = unpack('V', $__astroPHP_M, $t8)[1]; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
C151::f151(($l7 + 48) & 0xFFFFFFFF, $l1);
$t11 = $l7 + 48; if ($t11 < 0 || $t11 + 8 > $__astroPHP_N) __oob($t11);
$l14 = unpack('P', $__astroPHP_M, $t11)[1];
$t12 = $l7 + 56; if ($t12 < 0 || $t12 + 8 > $__astroPHP_N) __oob($t12);
$t13 = $l1 + 296; $t14 = unpack('P', $__astroPHP_M, $t12)[1]; if ($t13 < 0 || $t13 + 8 > $__astroPHP_N) __oob($t13);
__st64($__astroPHP_M, $t13, $t14);
$t15 = $l1 + 288; $t16 = $l14; if ($t15 < 0 || $t15 + 8 > $__astroPHP_N) __oob($t15);
__st64($__astroPHP_M, $t15, $t16);
C177::f177(($l7 + 40) & 0xFFFFFFFF, $l1, 1);
$t17 = $l7 + 44; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$l8 = unpack('V', $__astroPHP_M, $t17)[1];
$t18 = $l7 + 40; if ($t18 < 0 || $t18 + 1 > $__astroPHP_N) __oob($t18);
$l9 = ord($__astroPHP_M[$t18]);
do {
$t19 = $l1 + 296; if ($t19 < 0 || $t19 + 8 > $__astroPHP_N) __oob($t19);
$l10 = ((unpack('P', $__astroPHP_M, $t19)[1]) & 0xFFFFFFFF);
$t20 = (($l10 & 255) === 133);
if ($t20) { break 1; }
C154::f154(($l7 + 32) & 0xFFFFFFFF, $l10);
$t21 = $l7 + 32; if ($t21 < 0 || $t21 + 4 > $__astroPHP_N) __oob($t21);
$t22 = $l7 + 36; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$t23 = $l1 + 288; if ($t23 < 0 || $t23 + 8 > $__astroPHP_N) __oob($t23);
$l14 = unpack('P', $__astroPHP_M, $t23)[1];
$t24 = C155::f155(1081287, 1, unpack('V', $__astroPHP_M, $t21)[1], unpack('V', $__astroPHP_M, $t22)[1], ($l14 & 0xFFFFFFFF), ((__shru64($l14, 32)) & 0xFFFFFFFF), $l3, $l4);
C144::f144($l1, $t24);
} while (false);
$t25 = $l1 + 292; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1 + 548; $t27 = unpack('V', $__astroPHP_M, $t25)[1]; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
C151::f151(($l7 + 48) & 0xFFFFFFFF, $l1);
$t28 = $l7 + 48; if ($t28 < 0 || $t28 + 8 > $__astroPHP_N) __oob($t28);
$l14 = unpack('P', $__astroPHP_M, $t28)[1];
$t29 = $l7 + 56; if ($t29 < 0 || $t29 + 8 > $__astroPHP_N) __oob($t29);
$t30 = $l1 + 296; $t31 = unpack('P', $__astroPHP_M, $t29)[1]; if ($t30 < 0 || $t30 + 8 > $__astroPHP_N) __oob($t30);
__st64($__astroPHP_M, $t30, $t31);
$t32 = $l1 + 288; $t33 = $l14; if ($t32 < 0 || $t32 + 8 > $__astroPHP_N) __oob($t32);
__st64($__astroPHP_M, $t32, $t33);
C152::f152(($l7 + 24) & 0xFFFFFFFF, $l1, 6);
$t34 = $l1 + 548; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l3 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l7 + 28; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$l10 = unpack('V', $__astroPHP_M, $t35)[1];
$t36 = $l7 + 24; if ($t36 < 0 || $t36 + 1 > $__astroPHP_N) __oob($t36);
$l11 = ord($__astroPHP_M[$t36]);
do {
do {
$t37 = $l1 + 544; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l12 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = $l12 + 8; if ($t38 < 0 || $t38 + 4 > $__astroPHP_N) __oob($t38);
$l4 = unpack('V', $__astroPHP_M, $t38)[1];
$t39 = $l4 + 16; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l13 = unpack('V', $__astroPHP_M, $t39)[1];
$t40 = ($l13 >= 44);
if ($t40) { break 1; }
$l1 = 0;
break 2;
} while (false);
$l1 = 0;
$l13 = (($l13 + 4294967252) & 0xFFFFFFFF) & 4294967292;
$t41 = $l4; if ($t41 < 0 || $t41 + 4 > $__astroPHP_N) __oob($t41);
$t42 = ($l13 < (unpack('V', $__astroPHP_M, $t41)[1]));
if ($t42) { break 1; }
$t43 = $l4 + 16; $t44 = $l13; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
$l1 = $l13;
} while (false);
$l4 = $l1;
$l1 = $l4;
do {
$t45 = $l4;
if ($t45) { break 1; }
$t46 = C1786::f1786($l12, 4, 44);
$l1 = $t46;
} while (false);
$l1 = $l1;
$t47 = ($l1 === 0);
if ($t47) { break 2; }
$t48 = $l1 + 40; $t49 = $l6; if ($t48 < 0 || $t48 + 1 > $__astroPHP_N) __oob($t48);
$__astroPHP_M[$t48] = chr($t49 & 255);
$t50 = $l1 + 32; $t51 = 4294967295; if ($t50 < 0 || $t50 + 8 > $__astroPHP_N) __oob($t50);
__st64($__astroPHP_M, $t50, $t51);
$t52 = $l1 + 28; $t53 = $l10; if ($t52 < 0 || $t52 + 4 > $__astroPHP_N) __oob($t52);
$__astroPHP_M[$t52] = chr($t53 & 255); $__astroPHP_M[$t52 + 1] = chr(($t53 >> 8) & 255); $__astroPHP_M[$t52 + 2] = chr(($t53 >> 16) & 255); $__astroPHP_M[$t52 + 3] = chr(($t53 >> 24) & 255);
$t54 = $l1 + 24; $t55 = $l11; if ($t54 < 0 || $t54 + 1 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255);
$t56 = $l1 + 20; $t57 = $l8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$__astroPHP_M[$t56] = chr($t57 & 255); $__astroPHP_M[$t56 + 1] = chr(($t57 >> 8) & 255); $__astroPHP_M[$t56 + 2] = chr(($t57 >> 16) & 255); $__astroPHP_M[$t56 + 3] = chr(($t57 >> 24) & 255);
$t58 = $l1 + 16; $t59 = $l9; if ($t58 < 0 || $t58 + 1 > $__astroPHP_N) __oob($t58);
$__astroPHP_M[$t58] = chr($t59 & 255);
$t60 = $l1 + 12; $t61 = $l5; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
$t62 = $l1 + 8; $t63 = 16; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$__astroPHP_M[$t62] = chr($t63 & 255);
$t64 = $l1 + 4; $t65 = $l3; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$t66 = $l1; $t67 = $l2; if ($t66 < 0 || $t66 + 4 > $__astroPHP_N) __oob($t66);
$__astroPHP_M[$t66] = chr($t67 & 255); $__astroPHP_M[$t66 + 1] = chr(($t67 >> 8) & 255); $__astroPHP_M[$t66 + 2] = chr(($t67 >> 16) & 255); $__astroPHP_M[$t66 + 3] = chr(($t67 >> 24) & 255);
$l1 = $l1;
$l6 = 8;
} while (false);
$t68 = $l0; $t69 = $l6; if ($t68 < 0 || $t68 + 1 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255);
$t70 = $l0 + 4; $t71 = $l1; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$__astroPHP_M[$t70] = chr($t71 & 255); $__astroPHP_M[$t70 + 1] = chr(($t71 >> 8) & 255); $__astroPHP_M[$t70 + 2] = chr(($t71 >> 16) & 255); $__astroPHP_M[$t70 + 3] = chr(($t71 >> 24) & 255);
$__astroPHP_G0 = ($l7 + 64) & 0xFFFFFFFF;
return;
} while (false);
C1787::f1787();
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
