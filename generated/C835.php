<?php
namespace AstroPHP\Internal\Generated;
final class C835 {
public static function f835($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
do {
$t0 = $l0 + 56; if ($t0 < 0 || $t0 + 4 > $__astroPHP_N) __oob($t0);
$l2 = unpack('V', $__astroPHP_M, $t0)[1];
$t1 = $l0 + 52; if ($t1 < 0 || $t1 + 4 > $__astroPHP_N) __oob($t1);
$t2 = ($l2 === (unpack('V', $__astroPHP_M, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l2; if ($t3 < 0 || $t3 + 1 > $__astroPHP_N) __oob($t3);
$t4 = (__s32((__s8_32(ord($__astroPHP_M[$t3])))) > __s32(4294967295));
if ($t4) { break 2; }
$t5 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 3;
} while (false);
C1902::f1902(1079868);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t6 = $l0 + 56; $t7 = ($l2 + 1) & 0xFFFFFFFF; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$__astroPHP_M[$t6] = chr($t7 & 255); $__astroPHP_M[$t6 + 1] = chr(($t7 >> 8) & 255); $__astroPHP_M[$t6 + 2] = chr(($t7 >> 16) & 255); $__astroPHP_M[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
do {
$t8 = $l0 + 56; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$l2 = unpack('V', $__astroPHP_M, $t8)[1];
$t9 = $l0 + 52; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$t10 = ($l2 === (unpack('V', $__astroPHP_M, $t9)[1]));
if ($t10) { break 1; }
$t11 = $l2; if ($t11 < 0 || $t11 + 1 > $__astroPHP_N) __oob($t11);
$l3 = ord($__astroPHP_M[$t11]);
do {
do {
do {
do {
$t12 = (($l1 & 255) + 4294967145) & 0xFFFFFFFF;
if ($t12 === 0) { break 1; } elseif ($t12 === 1) { break 2; } elseif ($t12 === 2) { break 3; } else { break 1; }
} while (false);
$l3 = (int)((($l3 & 254) === 48));
break 3;
} while (false);
$l3 = (int)((($l3 & 248) === 48));
break 2;
} while (false);
$l4 = $l3 & 255;
$l3 = (($l4 > 96)) ? ((int)(($l4 < 103))) : ((($l4 > 64)) ? ((int)(($l4 < 71))) : ((int)((((($l3 + 4294967248) & 0xFFFFFFFF) & 255) < 10))));
} while (false);
$t13 = $l3;
if ($t13) { break 2; }
} while (false);
C466::f466($l0);
$t14 = $l0 + 52; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = $l0 + 56; $t16 = unpack('V', $__astroPHP_M, $t14)[1]; if ($t15 < 0 || $t15 + 4 > $__astroPHP_N) __oob($t15);
$__astroPHP_M[$t15] = chr($t16 & 255); $__astroPHP_M[$t15 + 1] = chr(($t16 >> 8) & 255); $__astroPHP_M[$t15 + 2] = chr(($t16 >> 16) & 255); $__astroPHP_M[$t15 + 3] = chr(($t16 >> 24) & 255);
$s0 = 0;
return $s0;
} while (false);
do {
do {
$t17 = $l2; if ($t17 < 0 || $t17 + 1 > $__astroPHP_N) __oob($t17);
$t18 = (__s32((__s8_32(ord($__astroPHP_M[$t17])))) > __s32(4294967295));
if ($t18) { break 1; }
$t19 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t20 = $l0 + 56; $t21 = ($l2 + 1) & 0xFFFFFFFF; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$__astroPHP_M[$t20] = chr($t21 & 255); $__astroPHP_M[$t20 + 1] = chr(($t21 >> 8) & 255); $__astroPHP_M[$t20 + 2] = chr(($t21 >> 16) & 255); $__astroPHP_M[$t20 + 3] = chr(($t21 >> 24) & 255);
} while (false);
do {
do {
$t22 = $l0 + 56; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l2 = unpack('V', $__astroPHP_M, $t22)[1];
$t23 = $l0 + 52; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l2 === (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
$l5 = ($l0 + 76) & 0xFFFFFFFF;
$l4 = (($l1 & 255) + 4294967145) & 0xFFFFFFFF;
$l2 = $l2;
while (true) {
\AstroPHP\Internal\Budget::tick();
do {
do {
do {
do {
do {
do {
do {
do {
$l2 = $l2;
$t25 = $l2; if ($t25 < 0 || $t25 + 1 > $__astroPHP_N) __oob($t25);
$l3 = ord($__astroPHP_M[$t25]);
$t26 = ($l3 !== 95);
if ($t26) { break 1; }
do {
do {
$t27 = $l2; if ($t27 < 0 || $t27 + 1 > $__astroPHP_N) __oob($t27);
$t28 = (__s32((__s8_32(ord($__astroPHP_M[$t27])))) > __s32(4294967295));
if ($t28) { break 1; }
$t29 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t30 = $l0 + 56; $t31 = ($l2 + 1) & 0xFFFFFFFF; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$__astroPHP_M[$t30] = chr($t31 & 255); $__astroPHP_M[$t30 + 1] = chr(($t31 >> 8) & 255); $__astroPHP_M[$t30 + 2] = chr(($t31 >> 16) & 255); $__astroPHP_M[$t30 + 3] = chr(($t31 >> 24) & 255);
} while (false);
$t32 = $l5; $t33 = 1; if ($t32 < 0 || $t32 + 1 > $__astroPHP_N) __oob($t32);
$__astroPHP_M[$t32] = chr($t33 & 255);
$t34 = $l0 + 56; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$l2 = unpack('V', $__astroPHP_M, $t34)[1];
$t35 = $l0 + 52; if ($t35 < 0 || $t35 + 4 > $__astroPHP_N) __oob($t35);
$t36 = ($l2 === (unpack('V', $__astroPHP_M, $t35)[1]));
if ($t36) { break 11; }
$t37 = $l2; if ($t37 < 0 || $t37 + 1 > $__astroPHP_N) __oob($t37);
$l3 = ord($__astroPHP_M[$t37]);
do {
$t38 = $l4;
if ($t38 === 0) { break 4; } elseif ($t38 === 1) { break 3; } elseif ($t38 === 2) { break 1; } else { break 4; }
} while (false);
$l6 = $l3 & 255;
$t39 = (((($l6 > 96)) ? ((int)(($l6 < 103))) : ((($l6 > 64)) ? ((int)(($l6 < 71))) : ((int)((((($l3 + 4294967248) & 0xFFFFFFFF) & 255) < 10))))) === 0);
if ($t39) { break 11; }
break 4;
} while (false);
do {
$t40 = $l4;
if ($t40 === 0) { break 6; } elseif ($t40 === 1) { break 5; } elseif ($t40 === 2) { break 1; } else { break 6; }
} while (false);
$t41 = (($l3 > 96)) ? ((int)(($l3 < 103))) : ((($l3 > 64)) ? ((int)(($l3 < 71))) : ((int)((((($l3 + 4294967248) & 0xFFFFFFFF) & 255) < 10))));
if ($t41) { break 6; }
break 9;
} while (false);
$t42 = (($l3 & 248) === 48);
if ($t42) { break 2; }
break 9;
} while (false);
$t43 = (($l3 & 254) !== 48);
if ($t43) { break 8; }
} while (false);
do {
$t44 = $l2; if ($t44 < 0 || $t44 + 1 > $__astroPHP_N) __oob($t44);
$t45 = (__s32((__s8_32(ord($__astroPHP_M[$t44])))) > __s32(4294967295));
if ($t45) { break 1; }
$t46 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 5;
} while (false);
$t47 = $l0 + 56; $t48 = ($l2 + 1) & 0xFFFFFFFF; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$__astroPHP_M[$t47] = chr($t48 & 255); $__astroPHP_M[$t47 + 1] = chr(($t48 >> 8) & 255); $__astroPHP_M[$t47 + 2] = chr(($t48 >> 16) & 255); $__astroPHP_M[$t47 + 3] = chr(($t48 >> 24) & 255);
break 4;
} while (false);
$t49 = (($l3 & 248) !== 48);
if ($t49) { break 5; }
break 2;
} while (false);
$t50 = (($l3 & 254) !== 48);
if ($t50) { break 4; }
} while (false);
do {
$t51 = $l2; if ($t51 < 0 || $t51 + 1 > $__astroPHP_N) __oob($t51);
$t52 = (__s32((__s8_32(ord($__astroPHP_M[$t51])))) > __s32(4294967295));
if ($t52) { break 1; }
$t53 = C297::f297(($l0 + 48) & 0xFFFFFFFF);
break 2;
} while (false);
$t54 = $l0 + 56; $t55 = ($l2 + 1) & 0xFFFFFFFF; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$__astroPHP_M[$t54] = chr($t55 & 255); $__astroPHP_M[$t54 + 1] = chr(($t55 >> 8) & 255); $__astroPHP_M[$t54 + 2] = chr(($t55 >> 16) & 255); $__astroPHP_M[$t54 + 3] = chr(($t55 >> 24) & 255);
} while (false);
$t56 = $l0 + 56; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l3 = unpack('V', $__astroPHP_M, $t56)[1];
$l2 = $l3;
$t57 = $l0 + 52; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ($l3 !== (unpack('V', $__astroPHP_M, $t57)[1]));
if ($t58) { continue 1; }
break;
}
} while (false);
do {
do {
$t59 = $l0 + 56; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$l2 = unpack('V', $__astroPHP_M, $t59)[1];
$t60 = $l0 + 52; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$t61 = ($l2 !== (unpack('V', $__astroPHP_M, $t60)[1]));
if ($t61) { break 1; }
$l2 = $l1;
break 2;
} while (false);
do {
$t62 = $l2; if ($t62 < 0 || $t62 + 1 > $__astroPHP_N) __oob($t62);
$t63 = ((ord($__astroPHP_M[$t62])) === 110);
if ($t63) { break 1; }
$l2 = $l1;
break 2;
} while (false);
$t64 = $l0 + 56; $t65 = ($l2 + 1) & 0xFFFFFFFF; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$__astroPHP_M[$t64] = chr($t65 & 255); $__astroPHP_M[$t64 + 1] = chr(($t65 >> 8) & 255); $__astroPHP_M[$t64 + 2] = chr(($t65 >> 16) & 255); $__astroPHP_M[$t64 + 3] = chr(($t65 >> 24) & 255);
$l2 = ($l1 + 6) & 0xFFFFFFFF;
} while (false);
$t66 = C836::f836($l0, $l2);
$s0 = $t66;
return $s0;
} while (false);
C466::f466($l0);
$t67 = $l0 + 52; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l0 + 56; $t69 = unpack('V', $__astroPHP_M, $t67)[1]; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
return 0;
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
