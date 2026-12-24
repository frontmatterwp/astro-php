<?php
namespace AstroValidation;
function f1744($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$l3 = ($l1 + 16) & 0xFFFFFFFF;
$l2 = ($l1 + 8) & 0xFFFFFFFF;
do {
do {
$t8 = $l1 + 30; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 0);
if ($t9) { break 1; }
$t10 = $l2; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) !== 64);
if ($t11) { break 1; }
$t12 = $l3; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = (((ord($__hbM[$t12])) & 255) !== 7);
if ($t13) { break 1; }
$t14 = $l1 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
f1615($l0, $l2);
$t15 = $l1 + 20; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l2; if ($t16 + 8 > $__hbN) __oob($t16);
$t17 = (unpack('V', $__hbM, $t15)[1]); $t18 = unpack('P', $__hbM, $t16)[1]; if ($t17 + 8 > $__hbN) __oob($t17);
__st64($__hbM, $t17, $t18);
break 2;
} while (false);
f1692($l0, $l2);
f1617($l0, $l3);
} while (false);
do {
$t19 = $l1 + 4; if ($t19 + 4 > $__hbN) __oob($t19);
$l2 = unpack('V', $__hbM, $t19)[1];
$t20 = ($l2 === 0);
if ($t20) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t21 = $l0 + 8; if ($t21 + 4 > $__hbN) __oob($t21);
$l2 = ($l2 - (unpack('V', $__hbM, $t21)[1])) & 0xFFFFFFFF;
$t22 = $l0 + 12; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = ($l2 < (unpack('V', $__hbM, $t22)[1]));
if ($t23) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t24 = $l0 + 16; if ($t24 + 4 > $__hbN) __oob($t24);
$t25 = $l1; $t26 = ((unpack('V', $__hbM, $t24)[1]) + $l2) & 0xFFFFFFFF; if ($t25 + 4 > $__hbN) __oob($t25);
$__hbM[$t25] = chr($t26 & 255); $__hbM[$t25 + 1] = chr(($t26 >> 8) & 255); $__hbM[$t25 + 2] = chr(($t26 >> 16) & 255); $__hbM[$t25 + 3] = chr(($t26 >> 24) & 255);
} while (false);
}

function f1745($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = ((unpack('V', $__hbM, $t0)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t1 = $l1; if ($t1 + 4 > $__hbN) __oob($t1);
$l1 = unpack('V', $__hbM, $t1)[1];
while (true) {
do {
do {
$t2 = ($l2 === 0);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l3 = unpack('V', $__hbM, $t3)[1];
do {
do {
do {
do {
do {
$t4 = $l1; if ($t4 + 1 > $__hbN) __oob($t4);
$t5 = ord($__hbM[$t4]);
if ($t5 === 0) { break 1; } elseif ($t5 === 1) { break 2; } elseif ($t5 === 2) { break 3; } elseif ($t5 === 3) { break 4; } elseif ($t5 === 4) { break 5; } else { break 1; }
} while (false);
f1725($l0, $l3);
break 6;
} while (false);
f1758($l0, $l3);
break 5;
} while (false);
f1765($l0, $l3);
break 4;
} while (false);
f1767($l0, $l3);
break 3;
} while (false);
f1753($l0, $l3);
break 2;
} while (false);
return;
} while (false);
$l1 = ($l1 + 8) & 0xFFFFFFFF;
$l2 = ($l2 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1746($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l2 = ($l1 + 4) & 0xFFFFFFFF;
do {
do {
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ord($__hbM[$t0]);
if ($t1 === 0) { break 1; } elseif ($t1 === 1) { break 2; } elseif ($t1 === 2) { break 3; } else { break 1; }
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
}

function f1747($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
f1685($l0, unpack('V', $__hbM, $t2)[1]);
return;
} while (false);
f1755($l0, $l1);
}

function f1748($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l3 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l3 = ($l3 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l3 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l3) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$l3 = ($l1 + 8) & 0xFFFFFFFF;
f2580(($l2 + 8) & 0xFFFFFFFF, $l3);
$t8 = $l1 + 48; if ($t8 + 4 > $__hbN) __oob($t8);
$l4 = unpack('V', $__hbM, $t8)[1];
$t9 = $l1 + 44; if ($t9 + 4 > $__hbN) __oob($t9);
$l5 = unpack('V', $__hbM, $t9)[1];
$t10 = $l2 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l6 = unpack('V', $__hbM, $t10)[1];
$t11 = $l2 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l7 = unpack('V', $__hbM, $t11)[1];
f1746($l0, $l3);
do {
do {
do {
$t12 = ($l7 !== $l5);
if ($t12) { break 1; }
$t13 = ($l6 === $l4);
if ($t13) { break 2; }
} while (false);
f1615($l0, ($l1 + 44) & 0xFFFFFFFF);
break 2;
} while (false);
f2580($l2, $l3);
$t14 = $l2; if ($t14 + 8 > $__hbN) __oob($t14);
$t15 = $l1 + 44; $t16 = unpack('P', $__hbM, $t14)[1]; if ($t15 + 8 > $__hbN) __oob($t15);
__st64($__hbM, $t15, $t16);
} while (false);
do {
$t17 = $l1 + 4; if ($t17 + 4 > $__hbN) __oob($t17);
$l3 = unpack('V', $__hbM, $t17)[1];
$t18 = ($l3 === 0);
if ($t18) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t19 = $l0 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
$l3 = ($l3 - (unpack('V', $__hbM, $t19)[1])) & 0xFFFFFFFF;
$t20 = $l0 + 12; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = ($l3 < (unpack('V', $__hbM, $t20)[1]));
if ($t21) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t22 = $l0 + 16; if ($t22 + 4 > $__hbN) __oob($t22);
$t23 = $l1; $t24 = ((unpack('V', $__hbM, $t22)[1]) + $l3) & 0xFFFFFFFF; if ($t23 + 4 > $__hbN) __oob($t23);
$__hbM[$t23] = chr($t24 & 255); $__hbM[$t23 + 1] = chr(($t24 >> 8) & 255); $__hbM[$t23 + 2] = chr(($t24 >> 16) & 255); $__hbM[$t23 + 3] = chr(($t24 >> 24) & 255);
} while (false);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1749($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1739($l0, ($l1 + 8) & 0xFFFFFFFF);
f1615($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1750($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1751($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
f1637($l0, unpack('V', $__hbM, $t8)[1]);
do {
$t9 = $l1 + 4; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
$t10 = ($l2 === 0);
if ($t10) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t11 = $l0 + 8; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = ($l2 - (unpack('V', $__hbM, $t11)[1])) & 0xFFFFFFFF;
$t12 = $l0 + 12; if ($t12 + 4 > $__hbN) __oob($t12);
$t13 = ($l2 < (unpack('V', $__hbM, $t12)[1]));
if ($t13) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t14 = $l0 + 16; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = $l1; $t16 = ((unpack('V', $__hbM, $t14)[1]) + $l2) & 0xFFFFFFFF; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
} while (false);
}

function f1752($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$t0 = $l1 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
do {
do {
do {
do {
do {
$t1 = $l1; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ord($__hbM[$t1]);
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } elseif ($t2 === 3) { break 4; } elseif ($t2 === 4) { break 5; } else { break 1; }
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
return;
} while (false);
f1736($l0, $l2);
return;
} while (false);
f1756($l0, $l2);
return;
} while (false);
f1615($l0, $l2);
}

function f1753($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1701($l0, $l1);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1754($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1734($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1637($l0, $l2);
} while (false);
do {
$t10 = $l1 + 20; if ($t10 + 1 > $__hbN) __oob($t10);
$t11 = ((ord($__hbM[$t10])) === 255);
if ($t11) { break 1; }
f1617($l0, ($l1 + 20) & 0xFFFFFFFF);
} while (false);
do {
$t12 = $l1 + 4; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = unpack('V', $__hbM, $t12)[1];
$t13 = ($l2 === 0);
if ($t13) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t14 = $l0 + 8; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = ($l2 - (unpack('V', $__hbM, $t14)[1])) & 0xFFFFFFFF;
$t15 = $l0 + 12; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = ($l2 < (unpack('V', $__hbM, $t15)[1]));
if ($t16) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t17 = $l0 + 16; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1; $t19 = ((unpack('V', $__hbM, $t17)[1]) + $l2) & 0xFFFFFFFF; if ($t18 + 4 > $__hbN) __oob($t18);
$__hbM[$t18] = chr($t19 & 255); $__hbM[$t18 + 1] = chr(($t19 >> 8) & 255); $__hbM[$t18 + 2] = chr(($t19 >> 16) & 255); $__hbM[$t18 + 3] = chr(($t19 >> 24) & 255);
} while (false);
}

function f1755($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$l2 = ord($__hbM[$t0]);
$t1 = (((($l2 + 4294967291) & 0xFFFFFFFF) & 255) < 43);
if ($t1) { break 1; }
f1702($l0, $l1);
return;
} while (false);
do {
$t2 = (($l2 & 62) !== 8);
if ($t2) { break 1; }
$t3 = $l1 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l1 = unpack('V', $__hbM, $t3)[1];
do {
$t4 = (($l2 & 255) !== 8);
if ($t4) { break 1; }
f1760($l0, $l1);
return;
} while (false);
f1762($l0, $l1);
return;
} while (false);
f2988(1100084);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1756($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
do {
do {
do {
do {
$t9 = $l1 + 8; if ($t9 + 1 > $__hbN) __oob($t9);
$t10 = ord($__hbM[$t9]);
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 3; } else { break 1; }
} while (false);
f1615($l0, $l2);
break 3;
} while (false);
f1756($l0, $l2);
break 2;
} while (false);
f1615($l0, $l2);
} while (false);
f1615($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t11 = $l1 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t13 = $l0 + 8; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = ($l2 - (unpack('V', $__hbM, $t13)[1])) & 0xFFFFFFFF;
$t14 = $l0 + 12; if ($t14 + 4 > $__hbN) __oob($t14);
$t15 = ($l2 < (unpack('V', $__hbM, $t14)[1]));
if ($t15) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t16 = $l0 + 16; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = $l1; $t18 = ((unpack('V', $__hbM, $t16)[1]) + $l2) & 0xFFFFFFFF; if ($t17 + 4 > $__hbN) __oob($t17);
$__hbM[$t17] = chr($t18 & 255); $__hbM[$t17 + 1] = chr(($t18 >> 8) & 255); $__hbM[$t17 + 2] = chr(($t18 >> 16) & 255); $__hbM[$t17 + 3] = chr(($t18 >> 24) & 255);
} while (false);
}

function f1757($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1617($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1618($l0, $l2);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1758($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1692($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1637($l0, $l2);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1759($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1755($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1760($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = ((unpack('V', $__hbM, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
while (true) {
do {
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
$t11 = $l2; if ($t11 + 1 > $__hbN) __oob($t11);
$t12 = ((ord($__hbM[$t11])) === 255);
if ($t12) { break 2; }
f1761($l0, $l2);
break 2;
} while (false);
do {
$t13 = $l1 + 24; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
f1759($l0, $l2);
} while (false);
do {
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ($l2 - (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l2 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l3; $t22 = ((unpack('V', $__hbM, $t20)[1]) + $l2) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
return;
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1761($l0, $l1) {
global $__hbM, $__hbN;
do {
$t0 = $l1; if ($t0 + 1 > $__hbN) __oob($t0);
$t1 = ((ord($__hbM[$t0])) !== 16);
if ($t1) { break 1; }
$t2 = $l1 + 4; if ($t2 + 4 > $__hbN) __oob($t2);
f1666($l0, unpack('V', $__hbM, $t2)[1]);
return;
} while (false);
f1755($l0, $l1);
}

function f1762($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
$t8 = $l1 + 12; if ($t8 + 4 > $__hbN) __oob($t8);
$l3 = ((unpack('V', $__hbM, $t8)[1]) << (3 & 31)) & 0xFFFFFFFF;
$t9 = $l1 + 8; if ($t9 + 4 > $__hbN) __oob($t9);
$l2 = unpack('V', $__hbM, $t9)[1];
while (true) {
do {
do {
$t10 = ($l3 === 0);
if ($t10) { break 1; }
$t11 = $l2 + 4; if ($t11 + 4 > $__hbN) __oob($t11);
$l4 = unpack('V', $__hbM, $t11)[1];
do {
$t12 = $l2; if ($t12 + 1 > $__hbN) __oob($t12);
$t13 = ((ord($__hbM[$t12])) !== 1);
if ($t13) { break 1; }
f1763($l0, $l4);
break 3;
} while (false);
f1764($l0, $l4);
break 2;
} while (false);
do {
$t14 = $l1 + 24; if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
f1759($l0, $l2);
} while (false);
do {
$t16 = $l1 + 4; if ($t16 + 4 > $__hbN) __oob($t16);
$l2 = unpack('V', $__hbM, $t16)[1];
$t17 = ($l2 === 0);
if ($t17) { break 1; }
$l3 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t18 = $l0 + 8; if ($t18 + 4 > $__hbN) __oob($t18);
$l2 = ($l2 - (unpack('V', $__hbM, $t18)[1])) & 0xFFFFFFFF;
$t19 = $l0 + 12; if ($t19 + 4 > $__hbN) __oob($t19);
$t20 = ($l2 < (unpack('V', $__hbM, $t19)[1]));
if ($t20) { break 1; }
f1711($l0, $l3);
return;
} while (false);
$t21 = $l0 + 16; if ($t21 + 4 > $__hbN) __oob($t21);
$t22 = $l3; $t23 = ((unpack('V', $__hbM, $t21)[1]) + $l2) & 0xFFFFFFFF; if ($t22 + 4 > $__hbN) __oob($t22);
$__hbM[$t22] = chr($t23 & 255); $__hbM[$t22 + 1] = chr(($t23 >> 8) & 255); $__hbM[$t22 + 2] = chr(($t23 >> 16) & 255); $__hbM[$t22 + 3] = chr(($t23 >> 24) & 255);
} while (false);
return;
} while (false);
$l2 = ($l2 + 8) & 0xFFFFFFFF;
$l3 = ($l3 + 4294967288) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
}

function f1763($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1692($l0, ($l1 + 8) & 0xFFFFFFFF);
f1761($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1764($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1615($l0, ($l1 + 8) & 0xFFFFFFFF);
do {
$t8 = $l1 + 36; if ($t8 + 1 > $__hbN) __oob($t8);
$t9 = ((ord($__hbM[$t8])) === 255);
if ($t9) { break 1; }
f1617($l0, ($l1 + 36) & 0xFFFFFFFF);
} while (false);
do {
$t10 = $l1 + 4; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t12 = $l0 + 8; if ($t12 + 4 > $__hbN) __oob($t12);
$l2 = ($l2 - (unpack('V', $__hbM, $t12)[1])) & 0xFFFFFFFF;
$t13 = $l0 + 12; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = ($l2 < (unpack('V', $__hbM, $t13)[1]));
if ($t14) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t15 = $l0 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
$t16 = $l1; $t17 = ((unpack('V', $__hbM, $t15)[1]) + $l2) & 0xFFFFFFFF; if ($t16 + 4 > $__hbN) __oob($t16);
$__hbM[$t16] = chr($t17 & 255); $__hbM[$t16 + 1] = chr(($t17 >> 8) & 255); $__hbM[$t16 + 2] = chr(($t17 >> 16) & 255); $__hbM[$t16 + 3] = chr(($t17 >> 24) & 255);
} while (false);
}

function f1765($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1616($l0, $l2);
} while (false);
do {
$t10 = $l1 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = unpack('V', $__hbM, $t10)[1];
$t11 = ($l2 === 0);
if ($t11) { break 1; }
f1639($l0, $l2);
} while (false);
$t12 = $l1 + 16; if ($t12 + 4 > $__hbN) __oob($t12);
f1640($l0, unpack('V', $__hbM, $t12)[1]);
do {
$t13 = $l1 + 20; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
f1637($l0, $l2);
} while (false);
do {
$t15 = $l1 + 4; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = unpack('V', $__hbM, $t15)[1];
$t16 = ($l2 === 0);
if ($t16) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t17 = $l0 + 8; if ($t17 + 4 > $__hbN) __oob($t17);
$l2 = ($l2 - (unpack('V', $__hbM, $t17)[1])) & 0xFFFFFFFF;
$t18 = $l0 + 12; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = ($l2 < (unpack('V', $__hbM, $t18)[1]));
if ($t19) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t20 = $l0 + 16; if ($t20 + 4 > $__hbN) __oob($t20);
$t21 = $l1; $t22 = ((unpack('V', $__hbM, $t20)[1]) + $l2) & 0xFFFFFFFF; if ($t21 + 4 > $__hbN) __oob($t21);
$__hbM[$t21] = chr($t22 & 255); $__hbM[$t21 + 1] = chr(($t22 >> 8) & 255); $__hbM[$t21 + 2] = chr(($t22 >> 16) & 255); $__hbM[$t21 + 3] = chr(($t22 >> 24) & 255);
} while (false);
}

function f1766($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
f1743($l0, ($l1 + 8) & 0xFFFFFFFF);
f1615($l0, ($l1 + 16) & 0xFFFFFFFF);
do {
$t8 = $l1 + 4; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t10 = $l0 + 8; if ($t10 + 4 > $__hbN) __oob($t10);
$l2 = ($l2 - (unpack('V', $__hbM, $t10)[1])) & 0xFFFFFFFF;
$t11 = $l0 + 12; if ($t11 + 4 > $__hbN) __oob($t11);
$t12 = ($l2 < (unpack('V', $__hbM, $t11)[1]));
if ($t12) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t13 = $l0 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
$t14 = $l1; $t15 = ((unpack('V', $__hbM, $t13)[1]) + $l2) & 0xFFFFFFFF; if ($t14 + 4 > $__hbN) __oob($t14);
$__hbM[$t14] = chr($t15 & 255); $__hbM[$t14 + 1] = chr(($t15 >> 8) & 255); $__hbM[$t14 + 2] = chr(($t15 >> 16) & 255); $__hbM[$t14 + 3] = chr(($t15 >> 24) & 255);
} while (false);
}

function f1767($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l1; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = ($l2 === 0);
if ($t1) { break 1; }
do {
$t2 = $l0 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$l2 = ($l2 - (unpack('V', $__hbM, $t2)[1])) & 0xFFFFFFFF;
$t3 = $l0 + 12; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = ($l2 < (unpack('V', $__hbM, $t3)[1]));
if ($t4) { break 1; }
f1711($l0, $l1);
break 2;
} while (false);
$t5 = $l0 + 16; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = $l1; $t7 = ((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
} while (false);
do {
$t8 = $l1 + 8; if ($t8 + 4 > $__hbN) __oob($t8);
$l2 = unpack('V', $__hbM, $t8)[1];
$t9 = ($l2 === 0);
if ($t9) { break 1; }
f1616($l0, $l2);
} while (false);
$t10 = $l1 + 12; if ($t10 + 4 > $__hbN) __oob($t10);
f1640($l0, unpack('V', $__hbM, $t10)[1]);
do {
$t11 = $l1 + 16; if ($t11 + 4 > $__hbN) __oob($t11);
$l2 = unpack('V', $__hbM, $t11)[1];
$t12 = ($l2 === 0);
if ($t12) { break 1; }
f1637($l0, $l2);
} while (false);
do {
$t13 = $l1 + 4; if ($t13 + 4 > $__hbN) __oob($t13);
$l2 = unpack('V', $__hbM, $t13)[1];
$t14 = ($l2 === 0);
if ($t14) { break 1; }
$l1 = ($l1 + 4) & 0xFFFFFFFF;
do {
$t15 = $l0 + 8; if ($t15 + 4 > $__hbN) __oob($t15);
$l2 = ($l2 - (unpack('V', $__hbM, $t15)[1])) & 0xFFFFFFFF;
$t16 = $l0 + 12; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ($l2 < (unpack('V', $__hbM, $t16)[1]));
if ($t17) { break 1; }
f1711($l0, $l1);
return;
} while (false);
$t18 = $l0 + 16; if ($t18 + 4 > $__hbN) __oob($t18);
$t19 = $l1; $t20 = ((unpack('V', $__hbM, $t18)[1]) + $l2) & 0xFFFFFFFF; if ($t19 + 4 > $__hbN) __oob($t19);
$__hbM[$t19] = chr($t20 & 255); $__hbM[$t19 + 1] = chr(($t20 >> 8) & 255); $__hbM[$t19 + 2] = chr(($t20 >> 16) & 255); $__hbM[$t19 + 3] = chr(($t20 >> 24) & 255);
} while (false);
}

function f1768($l0, $l1, $l2) {
global $__hbM, $__hbN;
$t0 = f2879($l2, $l1);
$t1 = $l0 + 4; $t2 = ($t0 - $l1) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0; $t4 = $l1; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
}

function f1769($l0) {
f1451($l0);
f2827($l0);
}

function f1770($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l1 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
f139($l1, ((unpack('V', $__hbM, $t1)[1]) - $l1) & 0xFFFFFFFF, 4);
}

function f1771($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
$l3 = 0;
$l2 = 0;
do {
$t0 = $l0 + 4; if ($t0 + 4 > $__hbN) __oob($t0);
$l3 = unpack('V', $__hbM, $t0)[1];
$t1 = $l1 + 4; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l3 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
$t3 = $l0; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l1; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = f3023(unpack('V', $__hbM, $t3)[1], unpack('V', $__hbM, $t4)[1], $l3);
$l2 = (int)(($t5 === 0));
} while (false);
return $l2;
}

function f1772($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = f2890($l1, $l2);
f2885(($l3 + 8) & 0xFFFFFFFF, $l2, 10, $t0);
$t1 = $l3 + 12; if ($t1 + 4 > $__hbN) __oob($t1);
$l2 = unpack('V', $__hbM, $t1)[1];
$t2 = $l3 + 8; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l0; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; $t6 = $l2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1773($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1779($l2, 34);
$l4 = ($l0 + $l1) & 0xFFFFFFFF;
while (true) {
$l5 = $l0;
do {
do {
do {
while (true) {
$l6 = 0;
$l7 = (0 - $l0) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
$l1 = ($l0 + $l8) & 0xFFFFFFFF;
do {
do {
do {
$l9 = ((($l7 + $l6) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$t0 = ($l9 > 7);
if ($t0) { break 1; }
$l6 = 0;
while (true) {
$l9 = ($l1 + $l6) & 0xFFFFFFFF;
$t1 = ($l9 === $l4);
if ($t1) { break 8; }
$l6 = ($l6 + 1) & 0xFFFFFFFF;
$t2 = $l9; if ($t2 + 1 > $__hbN) __oob($t2);
$l7 = ord($__hbM[$t2]);
$t3 = $l7 + 1129748; if ($t3 + 1 > $__hbN) __oob($t3);
$l9 = ord($__hbM[$t3]);
$t4 = ($l9 === 0);
if ($t4) { continue 1; }
break;
}
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$t5 = $l1; if ($t5 + 8 > $__hbN) __oob($t5);
$l10 = unpack('P', $__hbM, $t5)[1];
$t6 = $l3 + 8; $t7 = $l10; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = f1782(($l3 + 8) & 0xFFFFFFFF);
$l10 = (($l10 & (__add64(($l10 ^ -1157442765409226769), -72340172838076673))) & -9187201950435737472) | $t8;
$t9 = ($l10 === 0);
if ($t9) { break 2; }
$l6 = (((__ctz64($l10)) & 0xFFFFFFFF)) >> (3 & 31);
$t10 = (((($l0 + $l6) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF); if ($t10 + 1 > $__hbN) __oob($t10);
$l7 = ord($__hbM[$t10]);
$t11 = $l7 + 1129748; if ($t11 + 1 > $__hbN) __oob($t11);
$l9 = ord($__hbM[$t11]);
} while (false);
$l1 = ((($l0 + $l6) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF;
$t12 = (($l9 & 255) !== 88);
if ($t12) { break 6; }
$t13 = (($l1 + 1) & 0xFFFFFFFF); if ($t13 + 2 > $__hbN) __oob($t13);
$t14 = (((ord($__hbM[$t13]) | (ord($__hbM[$t13 + 1]) << 8))) === 48575);
if ($t14) { break 3; }
$l4 = ($l1 + (((((($l4 - $l6) & 0xFFFFFFFF) - $l0) & 0xFFFFFFFF) - $l8) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l0 = ($l1 + 3) & 0xFFFFFFFF;
continue 4;
} while (false);
$l6 = ($l6 + 4294967288) & 0xFFFFFFFF;
$l8 = ($l8 + 8) & 0xFFFFFFFF;
$l4 = ($l1 + $l9) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
f2874($l2, $l5, ($l1 - $l5) & 0xFFFFFFFF);
$l8 = ((((((($l4 - $l6) & 0xFFFFFFFF) - $l0) & 0xFFFFFFFF) - $l8) & 0xFFFFFFFF) + 4294967293) & 0xFFFFFFFF;
$t15 = ($l8 <= 3);
if ($t15) { break 4; }
$l0 = ($l1 + 7) & 0xFFFFFFFF;
$l4 = ((($l0 + $l8) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
do {
$l5 = ($l1 + 3) & 0xFFFFFFFF;
$t16 = $l5; if ($t16 + 4 > $__hbN) __oob($t16);
$t17 = ((unpack('V', $__hbM, $t16)[1]) === 1684432486);
if ($t17) { break 1; }
f2874($l2, 1100192, 2);
continue 2;
} while (false);
break;
}
f2874($l2, 1100173, 3);
continue 4;
} while (false);
f2874($l2, $l5, ($l4 - $l5) & 0xFFFFFFFF);
f1779($l2, 34);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
return;
} while (false);
f2874($l2, $l5, ($l1 - $l5) & 0xFFFFFFFF);
f2876($l9, $l7, $l2);
$l0 = ($l1 + 1) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
f2988(1100176);
throw new \RuntimeException('wasm trap: unreachable');
}

function f1774($l0, $l1) {
global $__hbM, $__hbN;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = $l0 + 12; if ($t2 + 4 > $__hbN) __oob($t2);
f1773(unpack('V', $__hbM, $t1)[1], unpack('V', $__hbM, $t2)[1], $l1);
}

function f1775($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 20; $t2 = 0; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 16; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f1777(($l2 + 16) & 0xFFFFFFFF, 1100164, 3, ($l0 + 8) & 0xFFFFFFFF);
do {
do {
$t6 = $l0 + 16; if ($t6 + 4 > $__hbN) __oob($t6);
$l1 = unpack('V', $__hbM, $t6)[1];
$t7 = $l1;
if ($t7) { break 1; }
break 2;
} while (false);
$t8 = $l0 + 20; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = unpack('V', $__hbM, $t8)[1];
} while (false);
$t9 = $l2 + 28; $t10 = $l0; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l2 + 24; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
f1778(($l2 + 16) & 0xFFFFFFFF, 1100167, 6, ($l2 + 24) & 0xFFFFFFFF);
$t13 = $l2 + 16; if ($t13 + 4 > $__hbN) __oob($t13);
f1779(unpack('V', $__hbM, $t13)[1], 125);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1776($l0, $l1) {
global $__hbM, $__hbN;
f1779($l1, 123);
$t0 = $l0 + 4; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l0; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
}

function f1777($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f1825($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1778($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f1843($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

function f1779($l0, $l1) {
global $__hbM, $__hbN;
$l2 = 0;
do {
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l2 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0; if ($t1 + 4 > $__hbN) __oob($t1);
$t2 = ($l2 !== (unpack('V', $__hbM, $t1)[1]));
if ($t2) { break 1; }
f2884($l0, $l1);
return;
} while (false);
$t3 = $l0 + 8; $t4 = ($l2 + 1) & 0xFFFFFFFF; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
$t5 = $l0 + 4; if ($t5 + 4 > $__hbN) __oob($t5);
$t6 = (((unpack('V', $__hbM, $t5)[1]) + $l2) & 0xFFFFFFFF); $t7 = $l1; if ($t6 + 1 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255);
}

function f1780($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l3 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l3;
f2840($l0, $l2);
$t0 = $l0 + 8; if ($t0 + 4 > $__hbN) __oob($t0);
$l4 = unpack('V', $__hbM, $t0)[1];
$t1 = $l0 + 8; $t2 = ($l4 + $l2) & 0xFFFFFFFF; if ($t1 + 4 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255); $__hbM[$t1 + 1] = chr(($t2 >> 8) & 255); $__hbM[$t1 + 2] = chr(($t2 >> 16) & 255); $__hbM[$t1 + 3] = chr(($t2 >> 24) & 255);
$t3 = $l0 + 4; if ($t3 + 4 > $__hbN) __oob($t3);
$l0 = unpack('V', $__hbM, $t3)[1];
$t4 = $l1 + 16; if ($t4 + 8 > $__hbN) __oob($t4);
$t5 = $l3 + 24; $t6 = unpack('P', $__hbM, $t4)[1]; if ($t5 + 8 > $__hbN) __oob($t5);
__st64($__hbM, $t5, $t6);
$t7 = $l1 + 8; if ($t7 + 8 > $__hbN) __oob($t7);
$t8 = $l3 + 16; $t9 = unpack('P', $__hbM, $t7)[1]; if ($t8 + 8 > $__hbN) __oob($t8);
__st64($__hbM, $t8, $t9);
$t10 = $l1; if ($t10 + 8 > $__hbN) __oob($t10);
$t11 = $l3 + 8; $t12 = unpack('P', $__hbM, $t10)[1]; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$l1 = ($l0 + $l4) & 0xFFFFFFFF;
$l0 = 0;
do {
while (true) {
$t13 = ($l0 === 24);
if ($t13) { break 2; }
do {
$l4 = ($l3 + $l0) & 0xFFFFFFFF;
$t14 = (($l4 + 12) & 0xFFFFFFFF); if ($t14 + 4 > $__hbN) __oob($t14);
$l2 = unpack('V', $__hbM, $t14)[1];
$t15 = ($l2 === 0);
if ($t15) { break 1; }
$t16 = (($l4 + 8) & 0xFFFFFFFF); if ($t16 + 4 > $__hbN) __oob($t16);
__copy($__hbM, $l1, unpack('V', $__hbM, $t16)[1], $l2);
} while (false);
$l0 = ($l0 + 8) & 0xFFFFFFFF;
$l1 = ($l1 + $l2) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__hbG0 = ($l3 + 32) & 0xFFFFFFFF;
}

function f1781($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
f1779($l2, 34);
$l4 = ($l0 + $l1) & 0xFFFFFFFF;
while (true) {
$l5 = 0;
$l6 = (0 - $l0) & 0xFFFFFFFF;
$l1 = $l0;
do {
while (true) {
do {
do {
do {
$l7 = ((($l6 + $l5) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF;
$t0 = ($l7 > 7);
if ($t0) { break 1; }
$l7 = 0;
while (true) {
$l6 = ($l1 + $l7) & 0xFFFFFFFF;
$t1 = ($l6 === $l4);
if ($t1) { break 6; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$t2 = $l6; if ($t2 + 1 > $__hbN) __oob($t2);
$l6 = ord($__hbM[$t2]);
$t3 = $l6 + 1130004; if ($t3 + 1 > $__hbN) __oob($t3);
$l8 = ord($__hbM[$t3]);
$t4 = ($l8 === 0);
if ($t4) { continue 1; }
break;
}
$l7 = ($l7 + 4294967295) & 0xFFFFFFFF;
break 2;
} while (false);
$t5 = $l1; if ($t5 + 8 > $__hbN) __oob($t5);
$t6 = $l3 + 8; $t7 = unpack('P', $__hbM, $t5)[1]; if ($t6 + 8 > $__hbN) __oob($t6);
__st64($__hbM, $t6, $t7);
$t8 = f1782(($l3 + 8) & 0xFFFFFFFF);
$l9 = $t8;
$t9 = ($l9 === 0);
if ($t9) { break 2; }
$l7 = (((__ctz64($l9)) & 0xFFFFFFFF)) >> (3 & 31);
$t10 = (($l1 + $l7) & 0xFFFFFFFF); if ($t10 + 1 > $__hbN) __oob($t10);
$l6 = ord($__hbM[$t10]);
$t11 = $l6 + 1130004; if ($t11 + 1 > $__hbN) __oob($t11);
$l8 = ord($__hbM[$t11]);
} while (false);
f2874($l2, $l0, ($l7 - $l5) & 0xFFFFFFFF);
f2876($l8, $l6, $l2);
$l1 = ((($l1 + $l7) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l4 = ((((((($l5 - (($l7 + $l0) & 0xFFFFFFFF)) & 0xFFFFFFFF) + $l1) & 0xFFFFFFFF) + $l4) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF;
$l0 = $l1;
continue 4;
} while (false);
$l5 = ($l5 + 4294967288) & 0xFFFFFFFF;
$l4 = ($l1 + $l7) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
break;
}
f2874($l2, $l0, ($l4 - $l0) & 0xFFFFFFFF);
f1779($l2, 34);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1782($l0) {
global $__hbM, $__hbN;
$l1 = 0;
$t0 = $l0; if ($t0 + 8 > $__hbN) __oob($t0);
$l1 = unpack('P', $__hbM, $t0)[1];
return (($l1 ^ -1) & (((__add64(($l1 ^ 2459565876494606882), -72340172838076673)) | (__add64($l1, -2314885530818453536))) | (__add64(($l1 ^ 6655295901103053916), -72340172838076673)))) & -9187201950435737472;
}

function f1783($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l2 + 12; $t1 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
f1784(($l2 + 12) & 0xFFFFFFFF, $l1);
$__hbG0 = ($l2 + 16) & 0xFFFFFFFF;
}

function f1784($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 32) & 0xFFFFFFFF;
$__hbG0 = $l2;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l0 = unpack('V', $__hbM, $t0)[1];
f1776(($l2 + 8) & 0xFFFFFFFF, $l1);
$t1 = $l2 + 20; $t2 = 0; if ($t1 + 1 > $__hbN) __oob($t1);
$__hbM[$t1] = chr($t2 & 255);
$t3 = $l2 + 8; if ($t3 + 4 > $__hbN) __oob($t3);
$t4 = $l2 + 16; $t5 = unpack('V', $__hbM, $t3)[1]; if ($t4 + 4 > $__hbN) __oob($t4);
$__hbM[$t4] = chr($t5 & 255); $__hbM[$t4 + 1] = chr(($t5 >> 8) & 255); $__hbM[$t4 + 2] = chr(($t5 >> 16) & 255); $__hbM[$t4 + 3] = chr(($t5 >> 24) & 255);
f1793(($l2 + 16) & 0xFFFFFFFF, 1100194, 4, 1105384);
$t6 = $l2 + 28; $t7 = ($l0 + 68) & 0xFFFFFFFF; if ($t6 + 4 > $__hbN) __oob($t6);
$__hbM[$t6] = chr($t7 & 255); $__hbM[$t6 + 1] = chr(($t7 >> 8) & 255); $__hbM[$t6 + 2] = chr(($t7 >> 16) & 255); $__hbM[$t6 + 3] = chr(($t7 >> 24) & 255);
$t8 = $l2 + 24; $t9 = ($l0 + 52) & 0xFFFFFFFF; if ($t8 + 4 > $__hbN) __oob($t8);
$__hbM[$t8] = chr($t9 & 255); $__hbM[$t8 + 1] = chr(($t9 >> 8) & 255); $__hbM[$t8 + 2] = chr(($t9 >> 16) & 255); $__hbM[$t8 + 3] = chr(($t9 >> 24) & 255);
f2082(($l2 + 16) & 0xFFFFFFFF, 1100384, 4, ($l2 + 24) & 0xFFFFFFFF);
$t10 = $l0 + 92; if ($t10 + 4 > $__hbN) __oob($t10);
$t11 = $l2 + 24; $t12 = (unpack('V', $__hbM, $t10)[1]) >> (8 & 31); if ($t11 + 1 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255);
f2491(($l2 + 16) & 0xFFFFFFFF, 1105392, 10, ($l2 + 24) & 0xFFFFFFFF);
f2492(($l2 + 16) & 0xFFFFFFFF, 1105402, 8, ($l0 + 32) & 0xFFFFFFFF);
$t13 = f2490($l0);
$t14 = $l0 + 4; if ($t14 + 4 > $__hbN) __oob($t14);
f1786(($l2 + 16) & 0xFFFFFFFF, $t13, unpack('V', $__hbM, $t14)[1]);
$t15 = $l2 + 16; if ($t15 + 4 > $__hbN) __oob($t15);
f1779(unpack('V', $__hbM, $t15)[1], 125);
$__hbG0 = ($l2 + 32) & 0xFFFFFFFF;
}

function f1785($l0, $l1, $l2, $l3, $l4) {
global $__hbM, $__hbN;
global $__hbG0;
$l5 = 0;
$l6 = 0;
$l5 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l5;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l6 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l6, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l5 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l5 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l5 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l5 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l5 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l5; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l5, ($l5 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l5 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l5 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l5 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l5 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l5; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l5 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l6, ($l5 + 24) & 0xFFFFFFFF, $l0);
f1781($l3, $l4, $l6);
$__hbG0 = ($l5 + 48) & 0xFFFFFFFF;
}

function f1786($l0, $l1, $l2) {
global $__hbM, $__hbN;
global $__hbG0;
$l3 = 0;
$l3 = ($__hbG0 - 16) & 0xFFFFFFFF;
$__hbG0 = $l3;
$t0 = $l3 + 12; $t1 = $l2; if ($t0 + 4 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255); $__hbM[$t0 + 1] = chr(($t1 >> 8) & 255); $__hbM[$t0 + 2] = chr(($t1 >> 16) & 255); $__hbM[$t0 + 3] = chr(($t1 >> 24) & 255);
$t2 = $l3 + 8; $t3 = $l1; if ($t2 + 4 > $__hbN) __oob($t2);
$__hbM[$t2] = chr($t3 & 255); $__hbM[$t2 + 1] = chr(($t3 >> 8) & 255); $__hbM[$t2 + 2] = chr(($t3 >> 16) & 255); $__hbM[$t2 + 3] = chr(($t3 >> 24) & 255);
f2510($l0, 1105423, 5, ($l3 + 8) & 0xFFFFFFFF);
f2510($l0, 1105428, 3, ($l3 + 12) & 0xFFFFFFFF);
do {
$t4 = $l0; if ($t4 + 4 > $__hbN) __oob($t4);
$t5 = (unpack('V', $__hbM, $t4)[1]) + 52; if ($t5 + 1 > $__hbN) __oob($t5);
$t6 = ((ord($__hbM[$t5])) !== 1);
if ($t6) { break 1; }
f2511($l0, 1105431, 5, ($l3 + 8) & 0xFFFFFFFF);
} while (false);
$__hbG0 = ($l3 + 16) & 0xFFFFFFFF;
}

function f1787($l0, $l1) {
global $__hbM, $__hbN;
global $__hbG0;
$l2 = 0;
$l2 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l2;
f1776($l2, $l1);
$t0 = $l2 + 12; $t1 = 0; if ($t0 + 1 > $__hbN) __oob($t0);
$__hbM[$t0] = chr($t1 & 255);
$t2 = $l2; if ($t2 + 4 > $__hbN) __oob($t2);
$t3 = $l2 + 8; $t4 = unpack('V', $__hbM, $t2)[1]; if ($t3 + 4 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255); $__hbM[$t3 + 1] = chr(($t4 >> 8) & 255); $__hbM[$t3 + 2] = chr(($t4 >> 16) & 255); $__hbM[$t3 + 3] = chr(($t4 >> 24) & 255);
f1785(($l2 + 8) & 0xFFFFFFFF, 1100194, 4, 1100198, 18);
$t5 = $l2 + 16; $t6 = 0; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l0; if ($t7 + 4 > $__hbN) __oob($t7);
$l1 = unpack('V', $__hbM, $t7)[1];
$t8 = $l1 + 16; if ($t8 + 4 > $__hbN) __oob($t8);
$l0 = unpack('V', $__hbM, $t8)[1];
$t9 = $l2 + 44; $t10 = 0; if ($t9 + 1 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255);
$t11 = $l2 + 32; $t12 = 4; if ($t11 + 8 > $__hbN) __oob($t11);
__st64($__hbM, $t11, $t12);
$t13 = $l2 + 28; $t14 = ($l1 + 8) & 0xFFFFFFFF; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l2 + 40; $t16 = $l0; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
f1788(($l2 + 8) & 0xFFFFFFFF, 1100216, 2, ($l2 + 16) & 0xFFFFFFFF);
f1789(($l2 + 8) & 0xFFFFFFFF, 1100218, 4, ($l1 + 20) & 0xFFFFFFFF);
f1790(($l2 + 8) & 0xFFFFFFFF, 1100222, 8, ($l1 + 33) & 0xFFFFFFFF);
$t17 = $l1; if ($t17 + 4 > $__hbN) __oob($t17);
$t18 = $l1 + 4; if ($t18 + 4 > $__hbN) __oob($t18);
f1786(($l2 + 8) & 0xFFFFFFFF, unpack('V', $__hbM, $t17)[1], unpack('V', $__hbM, $t18)[1]);
$t19 = $l2 + 8; if ($t19 + 4 > $__hbN) __oob($t19);
f1779(unpack('V', $__hbM, $t19)[1], 125);
$__hbG0 = ($l2 + 48) & 0xFFFFFFFF;
}

function f1788($l0, $l1, $l2, $l3) {
global $__hbM, $__hbN;
global $__hbG0;
$l4 = 0;
$l5 = 0;
$l4 = ($__hbG0 - 48) & 0xFFFFFFFF;
$__hbG0 = $l4;
$t0 = $l0; if ($t0 + 4 > $__hbN) __oob($t0);
$l5 = unpack('V', $__hbM, $t0)[1];
do {
do {
$t1 = $l0 + 4; if ($t1 + 1 > $__hbN) __oob($t1);
$t2 = ((ord($__hbM[$t1])) === 0);
if ($t2) { break 1; }
f1779($l5, 44);
break 2;
} while (false);
$t3 = $l0 + 4; $t4 = 1; if ($t3 + 1 > $__hbN) __oob($t3);
$__hbM[$t3] = chr($t4 & 255);
} while (false);
$t5 = $l4 + 20; $t6 = 2; if ($t5 + 4 > $__hbN) __oob($t5);
$__hbM[$t5] = chr($t6 & 255); $__hbM[$t5 + 1] = chr(($t6 >> 8) & 255); $__hbM[$t5 + 2] = chr(($t6 >> 16) & 255); $__hbM[$t5 + 3] = chr(($t6 >> 24) & 255);
$t7 = $l4 + 16; $t8 = 1105436; if ($t7 + 4 > $__hbN) __oob($t7);
$__hbM[$t7] = chr($t8 & 255); $__hbM[$t7 + 1] = chr(($t8 >> 8) & 255); $__hbM[$t7 + 2] = chr(($t8 >> 16) & 255); $__hbM[$t7 + 3] = chr(($t8 >> 24) & 255);
$t9 = $l4 + 12; $t10 = $l2; if ($t9 + 4 > $__hbN) __oob($t9);
$__hbM[$t9] = chr($t10 & 255); $__hbM[$t9 + 1] = chr(($t10 >> 8) & 255); $__hbM[$t9 + 2] = chr(($t10 >> 16) & 255); $__hbM[$t9 + 3] = chr(($t10 >> 24) & 255);
$t11 = $l4 + 8; $t12 = $l1; if ($t11 + 4 > $__hbN) __oob($t11);
$__hbM[$t11] = chr($t12 & 255); $__hbM[$t11 + 1] = chr(($t12 >> 8) & 255); $__hbM[$t11 + 2] = chr(($t12 >> 16) & 255); $__hbM[$t11 + 3] = chr(($t12 >> 24) & 255);
$t13 = $l4 + 4; $t14 = 1; if ($t13 + 4 > $__hbN) __oob($t13);
$__hbM[$t13] = chr($t14 & 255); $__hbM[$t13 + 1] = chr(($t14 >> 8) & 255); $__hbM[$t13 + 2] = chr(($t14 >> 16) & 255); $__hbM[$t13 + 3] = chr(($t14 >> 24) & 255);
$t15 = $l4; $t16 = 1100303; if ($t15 + 4 > $__hbN) __oob($t15);
$__hbM[$t15] = chr($t16 & 255); $__hbM[$t15 + 1] = chr(($t16 >> 8) & 255); $__hbM[$t15 + 2] = chr(($t16 >> 16) & 255); $__hbM[$t15 + 3] = chr(($t16 >> 24) & 255);
$t17 = f1842($l4, ($l4 + 24) & 0xFFFFFFFF);
$l0 = $t17;
$t18 = $l4 + 16; if ($t18 + 8 > $__hbN) __oob($t18);
$t19 = $l4 + 40; $t20 = unpack('P', $__hbM, $t18)[1]; if ($t19 + 8 > $__hbN) __oob($t19);
__st64($__hbM, $t19, $t20);
$t21 = $l4 + 8; if ($t21 + 8 > $__hbN) __oob($t21);
$t22 = $l4 + 32; $t23 = unpack('P', $__hbM, $t21)[1]; if ($t22 + 8 > $__hbN) __oob($t22);
__st64($__hbM, $t22, $t23);
$t24 = $l4; if ($t24 + 8 > $__hbN) __oob($t24);
$t25 = $l4 + 24; $t26 = unpack('P', $__hbM, $t24)[1]; if ($t25 + 8 > $__hbN) __oob($t25);
__st64($__hbM, $t25, $t26);
f1780($l5, ($l4 + 24) & 0xFFFFFFFF, $l0);
f1812($l3, $l5);
$__hbG0 = ($l4 + 48) & 0xFFFFFFFF;
}

