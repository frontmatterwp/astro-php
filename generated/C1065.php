<?php
namespace AstroPHP\Internal\Generated;
final class C1065 {
public static function f1065($l0, $l1) {
\AstroPHP\Internal\Budget::enter();
try {
global $__astroPHP_M, $__astroPHP_N;
$l2 = 0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = $l1; if ($t0 < 0 || $t0 + 1 > $__astroPHP_N) __oob($t0);
$l2 = ord($__astroPHP_M[$t0]);
$t1 = $l2;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } elseif ($t1 === 2) { break 4; } elseif ($t1 === 3) { break 5; } elseif ($t1 === 4) { break 6; } elseif ($t1 === 5) { break 1; } elseif ($t1 === 6) { break 1; } elseif ($t1 === 7) { break 1; } elseif ($t1 === 8) { break 1; } elseif ($t1 === 9) { break 1; } elseif ($t1 === 10) { break 1; } elseif ($t1 === 11) { break 1; } elseif ($t1 === 12) { break 1; } elseif ($t1 === 13) { break 1; } elseif ($t1 === 14) { break 1; } elseif ($t1 === 15) { break 1; } elseif ($t1 === 16) { break 1; } elseif ($t1 === 17) { break 1; } elseif ($t1 === 18) { break 1; } elseif ($t1 === 19) { break 1; } elseif ($t1 === 20) { break 1; } elseif ($t1 === 21) { break 1; } elseif ($t1 === 22) { break 1; } elseif ($t1 === 23) { break 1; } elseif ($t1 === 24) { break 1; } elseif ($t1 === 25) { break 1; } elseif ($t1 === 26) { break 1; } elseif ($t1 === 27) { break 1; } elseif ($t1 === 28) { break 1; } elseif ($t1 === 29) { break 1; } elseif ($t1 === 30) { break 1; } elseif ($t1 === 31) { break 1; } elseif ($t1 === 32) { break 1; } elseif ($t1 === 33) { break 1; } elseif ($t1 === 34) { break 1; } elseif ($t1 === 35) { break 1; } elseif ($t1 === 36) { break 1; } elseif ($t1 === 37) { break 1; } elseif ($t1 === 38) { break 1; } elseif ($t1 === 39) { break 1; } elseif ($t1 === 40) { break 1; } elseif ($t1 === 41) { break 1; } elseif ($t1 === 42) { break 1; } elseif ($t1 === 43) { break 1; } elseif ($t1 === 44) { break 1; } elseif ($t1 === 45) { break 1; } elseif ($t1 === 46) { break 1; } elseif ($t1 === 47) { break 1; } elseif ($t1 === 48) { break 7; } elseif ($t1 === 49) { break 7; } elseif ($t1 === 50) { break 7; } else { break 2; }
} while (false);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t2 = $l1 + 4; if ($t2 < 0 || $t2 + 4 > $__astroPHP_N) __oob($t2);
$l1 = unpack('V', $__astroPHP_M, $t2)[1];
$t3 = $l1; if ($t3 < 0 || $t3 + 4 > $__astroPHP_N) __oob($t3);
$l2 = unpack('V', $__astroPHP_M, $t3)[1];
$t4 = ($l2 === 0);
if ($t4) { break 1; }
do {
$t5 = $l0 + 8; if ($t5 < 0 || $t5 + 4 > $__astroPHP_N) __oob($t5);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t5)[1])) & 0xFFFFFFFF;
$t6 = $l0 + 12; if ($t6 < 0 || $t6 + 4 > $__astroPHP_N) __oob($t6);
$t7 = ($l2 < (unpack('V', $__astroPHP_M, $t6)[1]));
if ($t7) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t8 = $l0 + 16; if ($t8 < 0 || $t8 + 4 > $__astroPHP_N) __oob($t8);
$t9 = $l1; $t10 = ((unpack('V', $__astroPHP_M, $t8)[1]) + $l2) & 0xFFFFFFFF; if ($t9 < 0 || $t9 + 4 > $__astroPHP_N) __oob($t9);
$__astroPHP_M[$t9] = chr($t10 & 255); $__astroPHP_M[$t9 + 1] = chr(($t10 >> 8) & 255); $__astroPHP_M[$t9 + 2] = chr(($t10 >> 16) & 255); $__astroPHP_M[$t9 + 3] = chr(($t10 >> 24) & 255);
} while (false);
$t11 = $l1 + 4; if ($t11 < 0 || $t11 + 4 > $__astroPHP_N) __oob($t11);
$l2 = unpack('V', $__astroPHP_M, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 6; }
do {
$t13 = $l0 + 8; if ($t13 < 0 || $t13 + 4 > $__astroPHP_N) __oob($t13);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 < 0 || $t14 + 4 > $__astroPHP_N) __oob($t14);
$t15 = ($l2 < (unpack('V', $__astroPHP_M, $t14)[1]));
if ($t15) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 < 0 || $t16 + 4 > $__astroPHP_N) __oob($t16);
$t17 = $l1 + 4; $t18 = ((unpack('V', $__astroPHP_M, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 < 0 || $t17 + 4 > $__astroPHP_N) __oob($t17);
$__astroPHP_M[$t17] = chr($t18 & 255); $__astroPHP_M[$t17 + 1] = chr(($t18 >> 8) & 255); $__astroPHP_M[$t17 + 2] = chr(($t18 >> 16) & 255); $__astroPHP_M[$t17 + 3] = chr(($t18 >> 24) & 255);
return;
} while (false);
do {
$t19 = $l1 + 4; if ($t19 < 0 || $t19 + 4 > $__astroPHP_N) __oob($t19);
$l1 = unpack('V', $__astroPHP_M, $t19)[1];
$t20 = $l1; if ($t20 < 0 || $t20 + 4 > $__astroPHP_N) __oob($t20);
$l2 = unpack('V', $__astroPHP_M, $t20)[1];
$t21 = ($l2 === 0);
if ($t21) { break 1; }
do {
$t22 = $l0 + 8; if ($t22 < 0 || $t22 + 4 > $__astroPHP_N) __oob($t22);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t22)[1])) & 0xFFFFFFFF;
$t23 = $l0 + 12; if ($t23 < 0 || $t23 + 4 > $__astroPHP_N) __oob($t23);
$t24 = ($l2 < (unpack('V', $__astroPHP_M, $t23)[1]));
if ($t24) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t25 = $l0 + 16; if ($t25 < 0 || $t25 + 4 > $__astroPHP_N) __oob($t25);
$t26 = $l1; $t27 = ((unpack('V', $__astroPHP_M, $t25)[1]) + $l2) & 0xFFFFFFFF; if ($t26 < 0 || $t26 + 4 > $__astroPHP_N) __oob($t26);
$__astroPHP_M[$t26] = chr($t27 & 255); $__astroPHP_M[$t26 + 1] = chr(($t27 >> 8) & 255); $__astroPHP_M[$t26 + 2] = chr(($t27 >> 16) & 255); $__astroPHP_M[$t26 + 3] = chr(($t27 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
C1031::f1031($l0, ($l1 + 16) & 0xFFFFFFFF);
$t28 = $l1 + 4; if ($t28 < 0 || $t28 + 4 > $__astroPHP_N) __oob($t28);
$l2 = unpack('V', $__astroPHP_M, $t28)[1];
$t29 = ($l2 === 0);
if ($t29) { break 5; }
do {
$t30 = $l0 + 8; if ($t30 < 0 || $t30 + 4 > $__astroPHP_N) __oob($t30);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t30)[1])) & 0xFFFFFFFF;
$t31 = $l0 + 12; if ($t31 < 0 || $t31 + 4 > $__astroPHP_N) __oob($t31);
$t32 = ($l2 < (unpack('V', $__astroPHP_M, $t31)[1]));
if ($t32) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t33 = $l0 + 16; if ($t33 < 0 || $t33 + 4 > $__astroPHP_N) __oob($t33);
$t34 = $l1 + 4; $t35 = ((unpack('V', $__astroPHP_M, $t33)[1]) + $l2) & 0xFFFFFFFF; if ($t34 < 0 || $t34 + 4 > $__astroPHP_N) __oob($t34);
$__astroPHP_M[$t34] = chr($t35 & 255); $__astroPHP_M[$t34 + 1] = chr(($t35 >> 8) & 255); $__astroPHP_M[$t34 + 2] = chr(($t35 >> 16) & 255); $__astroPHP_M[$t34 + 3] = chr(($t35 >> 24) & 255);
return;
} while (false);
do {
$t36 = $l1 + 4; if ($t36 < 0 || $t36 + 4 > $__astroPHP_N) __oob($t36);
$l1 = unpack('V', $__astroPHP_M, $t36)[1];
$t37 = $l1; if ($t37 < 0 || $t37 + 4 > $__astroPHP_N) __oob($t37);
$l2 = unpack('V', $__astroPHP_M, $t37)[1];
$t38 = ($l2 === 0);
if ($t38) { break 1; }
do {
$t39 = $l0 + 8; if ($t39 < 0 || $t39 + 4 > $__astroPHP_N) __oob($t39);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t39)[1])) & 0xFFFFFFFF;
$t40 = $l0 + 12; if ($t40 < 0 || $t40 + 4 > $__astroPHP_N) __oob($t40);
$t41 = ($l2 < (unpack('V', $__astroPHP_M, $t40)[1]));
if ($t41) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t42 = $l0 + 16; if ($t42 < 0 || $t42 + 4 > $__astroPHP_N) __oob($t42);
$t43 = $l1; $t44 = ((unpack('V', $__astroPHP_M, $t42)[1]) + $l2) & 0xFFFFFFFF; if ($t43 < 0 || $t43 + 4 > $__astroPHP_N) __oob($t43);
$__astroPHP_M[$t43] = chr($t44 & 255); $__astroPHP_M[$t43 + 1] = chr(($t44 >> 8) & 255); $__astroPHP_M[$t43 + 2] = chr(($t44 >> 16) & 255); $__astroPHP_M[$t43 + 3] = chr(($t44 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
C1031::f1031($l0, ($l1 + 16) & 0xFFFFFFFF);
$t45 = $l1 + 4; if ($t45 < 0 || $t45 + 4 > $__astroPHP_N) __oob($t45);
$l2 = unpack('V', $__astroPHP_M, $t45)[1];
$t46 = ($l2 === 0);
if ($t46) { break 4; }
do {
$t47 = $l0 + 8; if ($t47 < 0 || $t47 + 4 > $__astroPHP_N) __oob($t47);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t47)[1])) & 0xFFFFFFFF;
$t48 = $l0 + 12; if ($t48 < 0 || $t48 + 4 > $__astroPHP_N) __oob($t48);
$t49 = ($l2 < (unpack('V', $__astroPHP_M, $t48)[1]));
if ($t49) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t50 = $l0 + 16; if ($t50 < 0 || $t50 + 4 > $__astroPHP_N) __oob($t50);
$t51 = $l1 + 4; $t52 = ((unpack('V', $__astroPHP_M, $t50)[1]) + $l2) & 0xFFFFFFFF; if ($t51 < 0 || $t51 + 4 > $__astroPHP_N) __oob($t51);
$__astroPHP_M[$t51] = chr($t52 & 255); $__astroPHP_M[$t51 + 1] = chr(($t52 >> 8) & 255); $__astroPHP_M[$t51 + 2] = chr(($t52 >> 16) & 255); $__astroPHP_M[$t51 + 3] = chr(($t52 >> 24) & 255);
return;
} while (false);
do {
$t53 = $l1 + 4; if ($t53 < 0 || $t53 + 4 > $__astroPHP_N) __oob($t53);
$l1 = unpack('V', $__astroPHP_M, $t53)[1];
$t54 = $l1; if ($t54 < 0 || $t54 + 4 > $__astroPHP_N) __oob($t54);
$l2 = unpack('V', $__astroPHP_M, $t54)[1];
$t55 = ($l2 === 0);
if ($t55) { break 1; }
do {
$t56 = $l0 + 8; if ($t56 < 0 || $t56 + 4 > $__astroPHP_N) __oob($t56);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t56)[1])) & 0xFFFFFFFF;
$t57 = $l0 + 12; if ($t57 < 0 || $t57 + 4 > $__astroPHP_N) __oob($t57);
$t58 = ($l2 < (unpack('V', $__astroPHP_M, $t57)[1]));
if ($t58) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t59 = $l0 + 16; if ($t59 < 0 || $t59 + 4 > $__astroPHP_N) __oob($t59);
$t60 = $l1; $t61 = ((unpack('V', $__astroPHP_M, $t59)[1]) + $l2) & 0xFFFFFFFF; if ($t60 < 0 || $t60 + 4 > $__astroPHP_N) __oob($t60);
$__astroPHP_M[$t60] = chr($t61 & 255); $__astroPHP_M[$t60 + 1] = chr(($t61 >> 8) & 255); $__astroPHP_M[$t60 + 2] = chr(($t61 >> 16) & 255); $__astroPHP_M[$t60 + 3] = chr(($t61 >> 24) & 255);
} while (false);
C1029::f1029($l0, ($l1 + 8) & 0xFFFFFFFF);
$t62 = $l1 + 4; if ($t62 < 0 || $t62 + 4 > $__astroPHP_N) __oob($t62);
$l2 = unpack('V', $__astroPHP_M, $t62)[1];
$t63 = ($l2 === 0);
if ($t63) { break 3; }
do {
$t64 = $l0 + 8; if ($t64 < 0 || $t64 + 4 > $__astroPHP_N) __oob($t64);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t64)[1])) & 0xFFFFFFFF;
$t65 = $l0 + 12; if ($t65 < 0 || $t65 + 4 > $__astroPHP_N) __oob($t65);
$t66 = ($l2 < (unpack('V', $__astroPHP_M, $t65)[1]));
if ($t66) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t67 = $l0 + 16; if ($t67 < 0 || $t67 + 4 > $__astroPHP_N) __oob($t67);
$t68 = $l1 + 4; $t69 = ((unpack('V', $__astroPHP_M, $t67)[1]) + $l2) & 0xFFFFFFFF; if ($t68 < 0 || $t68 + 4 > $__astroPHP_N) __oob($t68);
$__astroPHP_M[$t68] = chr($t69 & 255); $__astroPHP_M[$t68 + 1] = chr(($t69 >> 8) & 255); $__astroPHP_M[$t68 + 2] = chr(($t69 >> 16) & 255); $__astroPHP_M[$t68 + 3] = chr(($t69 >> 24) & 255);
return;
} while (false);
do {
$t70 = $l1 + 4; if ($t70 < 0 || $t70 + 4 > $__astroPHP_N) __oob($t70);
$l1 = unpack('V', $__astroPHP_M, $t70)[1];
$t71 = $l1; if ($t71 < 0 || $t71 + 4 > $__astroPHP_N) __oob($t71);
$l2 = unpack('V', $__astroPHP_M, $t71)[1];
$t72 = ($l2 === 0);
if ($t72) { break 1; }
do {
$t73 = $l0 + 8; if ($t73 < 0 || $t73 + 4 > $__astroPHP_N) __oob($t73);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t73)[1])) & 0xFFFFFFFF;
$t74 = $l0 + 12; if ($t74 < 0 || $t74 + 4 > $__astroPHP_N) __oob($t74);
$t75 = ($l2 < (unpack('V', $__astroPHP_M, $t74)[1]));
if ($t75) { break 1; }
C1028::f1028($l0, $l1);
break 2;
} while (false);
$t76 = $l0 + 16; if ($t76 < 0 || $t76 + 4 > $__astroPHP_N) __oob($t76);
$t77 = $l1; $t78 = ((unpack('V', $__astroPHP_M, $t76)[1]) + $l2) & 0xFFFFFFFF; if ($t77 < 0 || $t77 + 4 > $__astroPHP_N) __oob($t77);
$__astroPHP_M[$t77] = chr($t78 & 255); $__astroPHP_M[$t77 + 1] = chr(($t78 >> 8) & 255); $__astroPHP_M[$t77 + 2] = chr(($t78 >> 16) & 255); $__astroPHP_M[$t77 + 3] = chr(($t78 >> 24) & 255);
} while (false);
C1031::f1031($l0, ($l1 + 8) & 0xFFFFFFFF);
C1029::f1029($l0, ($l1 + 16) & 0xFFFFFFFF);
$t79 = $l1 + 4; if ($t79 < 0 || $t79 + 4 > $__astroPHP_N) __oob($t79);
$l2 = unpack('V', $__astroPHP_M, $t79)[1];
$t80 = ($l2 === 0);
if ($t80) { break 2; }
do {
$t81 = $l0 + 8; if ($t81 < 0 || $t81 + 4 > $__astroPHP_N) __oob($t81);
$l2 = ($l2 - (unpack('V', $__astroPHP_M, $t81)[1])) & 0xFFFFFFFF;
$t82 = $l0 + 12; if ($t82 < 0 || $t82 + 4 > $__astroPHP_N) __oob($t82);
$t83 = ($l2 < (unpack('V', $__astroPHP_M, $t82)[1]));
if ($t83) { break 1; }
C1028::f1028($l0, ($l1 + 4) & 0xFFFFFFFF);
return;
} while (false);
$t84 = $l0 + 16; if ($t84 < 0 || $t84 + 4 > $__astroPHP_N) __oob($t84);
$t85 = $l1 + 4; $t86 = ((unpack('V', $__astroPHP_M, $t84)[1]) + $l2) & 0xFFFFFFFF; if ($t85 < 0 || $t85 + 4 > $__astroPHP_N) __oob($t85);
$__astroPHP_M[$t85] = chr($t86 & 255); $__astroPHP_M[$t85 + 1] = chr(($t86 >> 8) & 255); $__astroPHP_M[$t85 + 2] = chr(($t86 >> 16) & 255); $__astroPHP_M[$t85 + 3] = chr(($t86 >> 24) & 255);
return;
} while (false);
$t87 = ($l2 <= 47);
if ($t87) { break 2; }
C1072::f1072($l0, $l1);
} while (false);
return;
} while (false);
C1902::f1902(1110876);
throw new \RuntimeException('wasm trap: unreachable');
} finally { \AstroPHP\Internal\Budget::leave(); }
}


}
